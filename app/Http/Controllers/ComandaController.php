<?php

namespace App\Http\Controllers;

use App\Domain\ClienteEntity;
use App\Domain\ComandaEntity;
use App\Domain\ComandaPagamentoEntity;
use App\Domain\ComandaProdutoEntity;
use App\Domain\ComandaServicoEntity;
use App\Domain\ProdutoEntity;
use App\Domain\ProfissionalEntity;
use App\Domain\ServicoEntity;
use App\Domain\TipoPagamentoEntity;
use App\Http\Services\ClienteService;
use App\Traits\Caixa as CaixaTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Class ComandaController
 * @package App\Http\Controllers
 */
class ComandaController extends Controller
{
    use CaixaTrait;

    const PAGE_SIZE = 10;

    /**
     * @var ClienteService
     */
    protected $clienteService;

    /**
     * Create a new controller instance.
     *
     * ComandaController constructor.
     * @param ClienteService $clienteService
     */
    public function __construct(ClienteService $clienteService)
    {
        $this->middleware('auth');
        $this->clienteService = $clienteService;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validatorFecharComanda(array $data)
    {
        return Validator::make($data, [
            'in_pago' => ['boolean', 'required'],
            'in_pago_cartao' => ['boolean', 'required'],
            'vl_total' => ['numeric', 'required'],
            'vl_pago' => ['numeric', 'required'],
            'vl_troco' => ['numeric', 'nullable'],
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param array $arrParams
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index($arrParams = array())
    {
        $comandas = DB::table('tb_comanda')
            ->select(
                'tb_comanda.id_comanda'
                , 'tb_cliente.no_cliente'
                , 'tb_comanda.updated_at'
                , 'tb_comanda.in_pago'
                , 'tb_comanda.vl_total'
            )
            ->leftJoin('tb_cliente', 'tb_comanda.id_cliente', '=', 'tb_cliente.id_cliente')
            ->where('tb_comanda.in_ativo', '=', true)
            ->orderBy('tb_comanda.in_pago')
            ->orderBy('tb_comanda.updated_at', 'DESC')
            ->paginate(self::PAGE_SIZE);
        return view('comanda.index', array_merge(['comandas' => $comandas], $arrParams));
    }

    /**
     * Show the form for creating a new resource.
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function create(Request $request)
    {
        if (CaixaTrait::isCaixaAberto() && CaixaTrait::isCaixaDeHoje()) {
            return view('comanda.create', $this->getSelectCliente());
        }
        if (CaixaTrait::isCaixaAberto()) {
            $request->session()->flash('message', ['text' => 'Favor fechar o caixa do dia anterior', 'class' => 'red']);
            return redirect()->route('caixa.show', CaixaTrait::getIdCaixaAberto());
        }
        $request->session()->flash('message', ['text' => 'Favor abrir o caixa', 'class' => 'red']);
        return redirect()->route('caixa.create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $cliente = $this->clienteService->cadastrarOuRecuperar($request->all());
        $comanda = $this->cadastrarComanda($cliente);
        $request->session()->flash('message', ['text' => 'Comanda cadastrada com sucesso!', 'class' => 'green']);
        return $this->redirect($comanda);
    }

    /**
     * @return array
     */
    public function getSelectCliente()
    {
        $collection = ClienteEntity::select('id_cliente', 'no_cliente', 'nu_telefone')->where('in_ativo', true)->orderBy('no_cliente')->get();
        return ['clientesSelect' => $collection];
    }

    /**
     * Show the form for editing the specified resource.
     * @param Request $request
     * @param ComandaEntity $comanda
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(Request $request, ComandaEntity $comanda)
    {
        $comandaServicos = $this->listarComandaServico($comanda);
        $comandaProdutos = $this->listarComandaProduto($comanda);
        $comandaPagamentos = $this->listarComandaPagamento($comanda);
        $comandaResumo = $comandaServicos->merge($comandaProdutos);
        $subtotal = $subtotalCartao = $valorPago = 0;
        foreach ($comandaResumo as $key => $item) {
            $valorItem = $item->nu_quantidade * $item->vl_venda;
            $comandaResumo[$key]->nu_total = $valorItem;
            $subtotal += $valorItem;
            $subtotalCartao += $item->nu_quantidade * $item->vl_venda_cartao;
        }
        $arrPagamentoComCartao = array();
        $arrPagamentoComDinheiro = array();
        foreach ($comandaPagamentos as $key => $item) {
            if ($item->id_tipo_pagamento === TipoPagamentoEntity::ID_CARTAO_DEBITO ||
                $item->id_tipo_pagamento === TipoPagamentoEntity::ID_CARTAO_CREDITO
            ) {
                $arrPagamentoComCartao[] = $item->vl_pagamento;
            } else {
                $arrPagamentoComDinheiro[] = $item->vl_pagamento;
            }
            $valorPago += $item->vl_pagamento;
        }
        $booCartao = sizeof($arrPagamentoComCartao) > 0;
        $totalOpcao = $this->calcularTaxaCartao($subtotal, $subtotalCartao, $arrPagamentoComDinheiro, $arrPagamentoComCartao);
        $totalDesconto = $this->calcularDescontoDinheiro($subtotal, $subtotalCartao, $arrPagamentoComDinheiro, $arrPagamentoComCartao);
        $total = $booCartao ?  $totalOpcao - $valorPago : $subtotal - $valorPago;
        $booPago = $booCartao ? $totalOpcao <= 0 : $total <= 0;
        if ($totalDesconto < 0 || $booPago) {
            $totalDesconto = 0;
        }
        return view('comanda.create', array_merge([
            'active' => $request->tab_active,
            'comanda' => $comanda,
            'servicos' => ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->get(),
            'produtos' => ProdutoEntity::where('in_ativo', true)->orderBy('no_produto')->get(),
            'profissionals' => ProfissionalEntity::where('in_ativo', true)->get(),
            'tipoPagamentos' => TipoPagamentoEntity::where('in_ativo', true)->orderBy('no_tipo_pagamento')->get(),
            'comandaServicos' => $comandaServicos,
            'comandaProdutos' => $comandaProdutos,
            'comandaPagamentos' => $comandaPagamentos,
            'comandaResumo' => $comandaResumo,
            'subtotal' => $subtotal,
            'subtotalOpcao' => $subtotalCartao,
            'total' => $totalDesconto,
            'totalOpcao' => $totalOpcao < 0 ? 0 : $totalOpcao,
            'booPagametoComCartao' => $booCartao,
            'totalPago' => $valorPago,
            'troco' => $booPago ? $booCartao ? abs($totalOpcao) : abs($total) : 0,
            'booPago' => $booPago,
        ], $this->getSelectCliente()));
    }

    /**
     * @param $subtotal
     * @param $subtotalCartao
     * @param $arrPagamentoComDinheiro
     * @param $arrPagamentoComCartao
     * @return float|int
     */
    private function calcularDescontoDinheiro($subtotal, $subtotalCartao, $arrPagamentoComDinheiro, $arrPagamentoComCartao)
    {
        if ($subtotal === 0) return $subtotal;
        $valorPagoCartao = array_sum($arrPagamentoComCartao);
        $valorPagoDinheiro = array_sum($arrPagamentoComDinheiro);
        if ($valorPagoCartao === 0) return $subtotal - $valorPagoDinheiro;
        $taxa = $subtotalCartao - $subtotal;
        $percentualRestante = 100 - (($valorPagoCartao * 100)/$subtotalCartao);
        return round((($percentualRestante/100) * $taxa) + ($subtotal - $valorPagoCartao) - $valorPagoDinheiro, 2);
    }

    /**
     * @param $subtotal
     * @param $subtotalCartao
     * @param $arrPagamentoComDinheiro
     * @param $arrPagamentoComCartao
     * @return float|int
     */
    private function calcularTaxaCartao($subtotal, $subtotalCartao, $arrPagamentoComDinheiro, $arrPagamentoComCartao)
    {
        if ($subtotal === 0) return $subtotal;
        $valorPagoCartao = array_sum($arrPagamentoComCartao);
        $valorPagoDinheiro = array_sum($arrPagamentoComDinheiro);
        $taxa = $subtotalCartao - $subtotal;
        $percentualRestante = 100 - (($valorPagoDinheiro * 100)/$subtotal);
        return round((($percentualRestante/100) * $taxa) + ($subtotal - $valorPagoDinheiro) - $valorPagoCartao, 2);
    }

    /**
     * @param Request $request
     * @param ComandaEntity $comanda
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, ComandaEntity $comanda)
    {
        if ($request->in_pago) {
            $this->validatorFecharComanda($request->all())->validate();
            $comanda->vl_total = (float) $request->vl_total;
            $comanda->vl_pago = (float) $request->vl_pago;
            $comanda->vl_troco = (float) $request->vl_troco;
            $comanda->in_pago = true;
            $comanda->in_pago_cartao = $request->in_pago_cartao;
            $comanda->save();
            $request->session()->flash('message', ['text' => 'Comanda finalizada com sucesso!', 'class' => 'green']);
            return redirect()->route('caixa.show', $this->getIdCaixaAberto());
        }
        $cliente = $this->clienteService->cadastrarOuRecuperar($request->all());
        $this->alterarComandaCliente($comanda, $cliente);
        $request->session()->flash('message', ['text' => 'Comanda atualizada com sucesso!', 'class' => 'green']);
        return $this->redirect($comanda);
    }

    /**
     * @param ClienteEntity $cliente
     * @return mixed
     */
    private function cadastrarComanda(ClienteEntity $cliente)
    {
        return ComandaEntity::create([
            'id_caixa' => $this->getIdCaixaAberto(),
            'id_cliente' => $cliente->id_cliente,
            'in_pago' => false,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
    }

    /**
     * @param ComandaEntity $comanda
     * @param ClienteEntity $cliente
     * @return bool
     */
    private function alterarComandaCliente(ComandaEntity $comanda, ClienteEntity $cliente)
    {
        $comanda->id_cliente = $cliente->id_cliente;
        return $comanda->save();
    }

    /**
     * @param ComandaEntity $comanda
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirect(ComandaEntity $comanda)
    {
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
    }

    /**
     * @param ComandaEntity $comanda
     * @return Collection
     */
    private function listarComandaServico(ComandaEntity $comanda): Collection
    {
        return ComandaServicoEntity::select('id_comanda_servico', 'no_servico as no_produto', 'users.name as no_profissional',
            'nu_quantidade', 'tb_comanda_servico.vl_venda', 'tb_comanda_servico.vl_venda_cartao', 'tb_servico.nu_desconto_promocional')
            ->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_comanda_servico.id_profissional')
            ->join('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->where('tb_comanda_servico.id_comanda', $comanda->id_comanda)
            ->orderBy('tb_comanda_servico.created_at', 'DESC')->get();
    }

    /**
     * @param ComandaEntity $comanda
     * @return Collection
     */
    private function listarComandaProduto(ComandaEntity $comanda): Collection
    {
        return ComandaProdutoEntity::select('id_comanda_produto', 'no_produto', 'nu_quantidade', 'tb_comanda_produto.vl_venda',
            'tb_comanda_produto.vl_venda_cartao', 'tb_produto.nu_desconto_promocional')
            ->join('tb_produto', 'tb_produto.id_produto', '=', 'tb_comanda_produto.id_produto')
            ->where('tb_comanda_produto.id_comanda', $comanda->id_comanda)
            ->orderBy('tb_comanda_produto.created_at', 'DESC')->get();
    }

    /**
     * @param ComandaEntity $comanda
     * @return Collection
     */
    private function listarComandaPagamento(ComandaEntity $comanda): Collection
    {
        return ComandaPagamentoEntity::select('id_comanda_pagamento', 'tb_comanda_pagamento.id_tipo_pagamento', 'no_tipo_pagamento', 'vl_pagamento')
            ->join('tb_tipo_pagamento', 'tb_tipo_pagamento.id_tipo_pagamento', '=', 'tb_comanda_pagamento.id_tipo_pagamento')
            ->where('tb_comanda_pagamento.id_comanda', $comanda->id_comanda)
            ->orderBy('tb_comanda_pagamento.created_at', 'DESC')->get();
    }

    /**
     * @param ComandaEntity $comanda
     * @return array
     */
    public function show(ComandaEntity $comanda)
    {
        $comandaServicos = $this->listarComandaServico($comanda);
        $comandaProdutos = $this->listarComandaProduto($comanda);
        $comandaResumo = $comandaServicos->merge($comandaProdutos);
        $valorSubtotal = 0;
        foreach ($comandaResumo as $item) {
            $valorSubtotal += $item->nu_quantidade * $item->vl_venda;
        }
        $taxaCartao = $comanda->vl_total - $valorSubtotal;
        return [
            'comanda' => $comanda,
            'comandaResumo' => $comandaResumo,
            'valorTotal' => number_format($comanda->vl_total, 2, ',', '.'),
            'valorPago' => number_format($comanda->vl_pago, 2, ',', '.'),
            'valorTroco' => number_format($comanda->vl_troco, 2, ',', '.'),
            'valorSubtotal' => number_format($valorSubtotal, 2, ',', '.'),
            'taxaCartao' => number_format($taxaCartao, 2, ',', '.'),
        ];
    }
}
