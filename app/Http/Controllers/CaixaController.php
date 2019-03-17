<?php

namespace App\Http\Controllers;

use App\Caixa as CaixaEntity;
use App\Comanda;
use App\Services\CaixaService;
use App\Services\ComandaService;
use App\Traits\Caixa as CaixaTrait;
use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use stdClass;

/**
 * Class CaixaController
 * @package App\Http\Controllers
 */
class CaixaController extends Controller
{
    use CaixaTrait;

    /**
     * @var CaixaService
     */
    protected $caixaService;

    /**
     * @var ComandaService
     */
    protected $comandaService;

    /**
     * Create a new controller instance.
     *
     * CaixaController constructor.
     * @param CaixaService $service
     * @param ComandaService $comandaService
     */
    public function __construct(CaixaService $service, ComandaService $comandaService)
    {
        $this->middleware('auth');
        $this->caixaService = $service;
        $this->comandaService = $comandaService;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'vl_inicial' => ['required', 'string'],
            'ds_observacao' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        return view('caixa.index', [
            'caixas' => $this->caixaService->listarCaixaAntigo(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if ($this->isCaixaAberto()) {
            return redirect()->route('caixa.show', $this->getIdCaixaAberto());
        } else {
            return view('caixa.create');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        $caixa = CaixaEntity::create([
            'vl_inicial' => Utils::replaceVirgulaPonto($request->vl_inicial),
            'ds_observacao' => $request->ds_observacao,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        $request->session()->flash('message', ['text' => 'Caixa aberto com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.show', $caixa);
    }

    /**
     * Display the specified resource.
     *
     * @param  CaixaEntity $caixa
     * @return \Illuminate\Http\Response
     */
    public function show(CaixaEntity $caixa)
    {
        $entradas = $this->listarEntrada($caixa);
        $retiradaController = new RetiradaController();
        $saidas = $retiradaController->listar(['id_caixa' => $caixa->id_caixa]);
        $totalPagamento = $this->getTotalPagamento($caixa);
        $totalServico = $this->getTotalServicoCaixa($caixa);
        $totalProduto = $this->getTotalProdutoCaixa($caixa);

        return view('caixa.show', [
            'caixa' => $caixa,
            'entradas' => $entradas,
            'saidas' => $saidas,
            'saldoSaida' => $this->getSaldoSaida($caixa, $saidas),
            'saldo' => $this->getSaldo($caixa, $totalPagamento),
            'saldoServico' => $totalServico ? $totalServico->vl_total : 0,
            'saldoProduto' => $totalProduto ? $totalProduto->vl_total : 0,
        ]);
    }

    /**
     * @param $totalPagamento
     * @param $caixa
     * @return mixed
     */
    private function getSaldo(CaixaEntity $caixa, $totalPagamento = null)
    {
        $totalPagamento = $totalPagamento ?? $this->getTotalPagamento($caixa);
        $saldoSaida = $saldoSaida ?? $this->getSaldoSaida($caixa);
        return $totalPagamento ? $totalPagamento->vl_total_pagamento + $caixa->vl_inicial - $saldoSaida : -$saldoSaida;
    }

    /**
     * @param CaixaEntity $caixa
     * @param null $saidas
     * @return int
     */
    private function getSaldoSaida(CaixaEntity $caixa, $saidas = null)
    {
        $retiradaController = new RetiradaController();
        $saidas = $saidas ?? $retiradaController->listar(['id_caixa' => $caixa->id_caixa]);
        $saldoSaida = 0;
        foreach ($saidas as $item) {
            $saldoSaida += $item->vl_total;
        }
        return $saldoSaida;
    }


    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    private function getTotalPagamento(CaixaEntity $caixa): ?stdClass
    {
        $comandasPagamentoSubQuery = DB::table('tb_comanda_pagamento')
            ->select('id_comanda', DB::raw('SUM(vl_pagamento) as vl_pagamento'))
            ->groupBy('id_comanda');
        return DB::table('tb_comanda')
            ->select('id_caixa', DB::raw('SUM(cp.vl_pagamento) - SUM(tb_comanda.vl_troco) as vl_total_pagamento'))
            ->joinSub($comandasPagamentoSubQuery, 'cp', function ($join) {
                $join->on('tb_comanda.id_comanda', '=', 'cp.id_comanda');
            })
            ->groupBy('id_caixa')
            ->where([
                ['tb_comanda.id_caixa', '=', $caixa->id_caixa],
                ['tb_comanda.in_pago', '=', true],
            ])->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    private function listarEntrada(CaixaEntity $caixa)
    {
        return $this->comandaService->listar($caixa);
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    private function getTotalServicoCaixa(CaixaEntity $caixa): stdClass
    {
        return DB::table('tb_comanda_servico')
            ->select(
                DB::raw('SUM(tb_comanda_servico.nu_quantidade * tb_comanda_servico.vl_venda) as vl_total')
            )->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_servico.id_comanda')
            ->join('tb_caixa', 'tb_comanda.id_caixa', '=', 'tb_caixa.id_caixa')
            ->where([['tb_caixa.id_caixa', $caixa->id_caixa], ['tb_comanda.in_pago', true]])->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    private function getTotalProdutoCaixa(CaixaEntity $caixa): stdClass
    {
        return DB::table('tb_comanda_produto')
            ->select(
                DB::raw('SUM(tb_comanda_produto.nu_quantidade * tb_comanda_produto.vl_venda) as vl_total')
            )->join('tb_produto', 'tb_produto.id_produto', '=', 'tb_comanda_produto.id_produto')
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_produto.id_comanda')
            ->join('tb_caixa', 'tb_comanda.id_caixa', '=', 'tb_caixa.id_caixa')
            ->where([['tb_caixa.id_caixa', $caixa->id_caixa], ['tb_comanda.in_pago', true]])->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CaixaEntity $caixa, Request $request)
    {
        Validator::make($request->all(), [
            'ds_observacao' => ['nullable', 'string', 'max:1000'],
        ])->validate();
        $comanda = Comanda::where(['id_caixa' => $caixa->id_caixa, 'in_pago' => false])->count();
        if ($comanda) {
            $request->session()->flash('message', ['text' => 'Finalize todas as comandas do caixa e tente novamente!', 'class' => 'red']);
            return redirect()->route('comanda.index');
        }
        $caixa->ds_observacao = $request->ds_observacao;
        $caixa->vl_final = $this->getSaldo($caixa);
        $caixa->dt_fechamento = new \DateTime();
        $caixa->save();
        $request->session()->flash('message', ['text' => 'Caixa fechado com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.index');
    }
}
