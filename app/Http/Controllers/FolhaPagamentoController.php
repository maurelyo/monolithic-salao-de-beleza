<?php

namespace App\Http\Controllers;

use App\Profissional;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FolhaPagamentoController extends Controller
{
    const PAGE_SIZE = 10;

    /**
     * @var RetiradaController
     */
    private $retiradaController;

    /**
     * @var ComandaServicoController
     */
    private $comandaServicoController;

    /**
     * @var ComandaProdutoController
     */
    private $comandaProdutoController;

    /**
     * @var ComandaPagamentoController
     */
    private $comandaPagamentoController;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->retiradaController = new RetiradaController();
        $this->comandaServicoController = new ComandaServicoController();
        $this->comandaProdutoController = new ComandaProdutoController();
        $this->comandaPagamentoController = new ComandaPagamentoController();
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
            'dt_inicial' => ['date', 'required'],
            'dt_final' => ['date', 'required', 'after_or_equal:dt_inicial'],
        ]);
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        return view('folha-pagamento.index', [
            'booOcultar' => true,
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function update(Request $request)
    {
        $dtInicial = DateTime::createFromFormat('d/m/Y', $request->dt_inicial);
        $dtFinal = DateTime::createFromFormat('d/m/Y', $request->dt_final);
        $this->validator(['dt_inicial' => $dtInicial, 'dt_final' => $dtFinal])->validate();

        $folhaPagamento = $this->getFolhaPagamento($dtInicial, $dtFinal);
        $retiradas = $this->retiradaController->getTotalPeriodo($dtInicial, $dtFinal);
        $servicos = $this->comandaServicoController->getTotalPeriodo($dtInicial, $dtFinal);
        $produtos = $this->comandaProdutoController->getTotalPeriodo($dtInicial, $dtFinal);
        $pagamentos = $this->comandaPagamentoController->getTotalPeriodo($dtInicial, $dtFinal);
        $vlTotalPagamento = $this->getTotalFloat($pagamentos->get(), 'vl_pagamento');
        $vlTotalServico = $this->getTotalFloat($servicos->get(), 'vl_comanda_servico');
        $vlTotalProduto = $this->getTotalFloat($produtos->get(), 'vl_comanda_produto');
        $vlTotalRetirada = $this->getTotalFloat($retiradas, 'vl_total_retirada');

        return view('folha-pagamento.index', [
            'booOcultar' => false,
            'dtInicial' => $dtInicial,
            'dtFinal' => $dtFinal,
            'retiradas' => $retiradas,
            'pagamentos' => $folhaPagamento->paginate(self::PAGE_SIZE),
            'vlTotalPagamento' => Utils::money($vlTotalPagamento),
            'vlTotalServico' => Utils::money($vlTotalServico),
            'vlTotalProduto' => Utils::money($vlTotalProduto),
            'vlTotalTaxa' => Utils::money($vlTotalPagamento - $vlTotalServico - $vlTotalProduto),
            'vlTotalRetirada' => Utils::money($vlTotalRetirada),
            'vlTotalSalario' => Utils::money($this->getTotalFloat($folhaPagamento->get(), 'vl_salario_liquido')),
            'vlDisponivel' => Utils::money($vlTotalPagamento - $vlTotalRetirada),
        ]);
    }

    /**
     * Lista o total de pagamentos a serem realizados de acordo com os serviços realizados
     * nos caixas fechados para o período apresentado
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return Builder
     */
    private function getFolhaPagamento(DateTime $dtInicial, DateTime $dtFinal)
    {
        $retiradasSubQuery = $this->retiradaController->getTotalProfissionais($dtInicial, $dtFinal);
        $servicoPeriodoSubQuery = $this->getServicosCaixa($dtInicial, $dtFinal);

        return DB::table("tb_profissional as pr")
            ->select(
                'users.name as no_profissional'
                , 'pr.id_profissional'
                , 'pr.co_cnpj'
                , DB::raw('SUM(salario.vl_comanda_servico) as vl_salario')
                , DB::raw('re.vl_total_retirada as vl_retirada')
                , DB::raw('
                    CASE WHEN 
                        re.vl_total_retirada IS NULL THEN
                        SUM(salario.vl_comanda_servico)
                    ELSE
                        SUM(salario.vl_comanda_servico) - cast(re.vl_total_retirada as float)
                    END as vl_salario_liquido
                ')
            )
            ->join('users', 'users.id', '=', 'pr.id_usuario')
            ->joinSub($servicoPeriodoSubQuery, 'salario', function ($join) {
                $join->on('pr.id_profissional', '=', 'salario.id_profissional');
            })
            ->leftJoinSub($retiradasSubQuery, 're', function ($join) {
                $join->on('re.id_profissional', '=', 'pr.id_profissional');
            })
            ->groupBy('users.name', 'pr.id_profissional', 'pr.co_cnpj', 're.vl_total_retirada')
            ->orderBy('users.name');
    }

    /**
     * Retorna o total realizado por profissional nos caixas
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return Builder
     */
    private function getServicosCaixa(DateTime $dtInicial, DateTime $dtFinal)
    {
        $servicoSubQuery = $this->comandaServicoController->getTotalComissaoPeriodo($dtInicial, $dtFinal);

        return DB::table('tb_caixa as ca')
            ->select(
                'cs.id_profissional'
                , 'cstemp.vl_comanda_servico'
            )
            ->join('tb_comanda as co', 'co.id_caixa', '=', 'ca.id_caixa')
            ->join('tb_comanda_servico as cs', 'cs.id_comanda', '=', 'co.id_comanda')
            ->joinSub($servicoSubQuery, 'cstemp', function ($join) {
                $join->on('cs.id_profissional', '=', 'cstemp.id_profissional');
            })
            ->groupBy('cs.id_profissional', 'cstemp.vl_comanda_servico')
            ->where(['ca.in_ativo' => true])
            ->whereBetween('cs.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);
    }

    /**
     * Soma todos os registros para exibir um totalizador formatado pt-BR
     *
     * @param Collection $registros
     * @return float
     */
    private function getTotalFloat(Collection $registros, string $strNoCampo): float
    {
        $vlTotal= 0;
        foreach ($registros as $registro) {
            $vlTotal += $registro->$strNoCampo;
        }
        return $vlTotal;
    }

    /**
     * Display the specified resource.
     *
     * @param Profissional $profissional
     * @param string $dtInicial
     * @param string $dtFinal
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show(Profissional $profissional, string $dtInicial, string $dtFinal)
    {
        $dtInicial = DateTime::createFromFormat('Y-m-d', $dtInicial);
        $dtFinal = DateTime::createFromFormat('Y-m-d', $dtFinal);
        $arrPeriodo = ['dt_inicial' => $dtInicial, 'dt_final' => $dtFinal];
        $this->validator($arrPeriodo)->validate();

        return view('folha-pagamento.show', [
            'profissional' => $profissional,
            'lancamentos' => $this->listarLancamentosMensais($profissional, $dtInicial, $dtFinal),
            'totalServico' => $this->comandaServicoController->getTotalProfissional($profissional, $dtInicial, $dtFinal),
            'totalRetirada' => $this->retiradaController->getTotalProfissional($profissional, $dtInicial, $dtFinal),
            'dtInicial' => $dtInicial,
            'dtFinal' => $dtFinal,
        ]);


    }

    /**
     * @param Profissional $profissional
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function listarLancamentosMensais(Profissional $profissional, DateTime $dtInicial, DateTime $dtFinal)
    {
        $queryRetirada = DB::table('tb_retirada')
            ->select(
                'tb_retirada.id_retirada as id'
                , 'tb_retirada.ds_observacao'
                , DB::raw('\'N/A\' as no_cliente')
                , 'tb_tipo_retirada.no_tipo_retirada as no_tipo'
                , 'tb_retirada.created_at'
                , 'tb_retirada.vl_total'
                , DB::raw('true as is_retirada')
            )
            ->leftJoin('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_retirada.id_profissional')
            ->leftJoin('tb_tipo_retirada', 'tb_tipo_retirada.id_tipo_retirada', '=', 'tb_retirada.id_tipo_retirada')
            ->leftJoin('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->where([['tb_retirada.id_profissional', $profissional->id_profissional], ['tb_retirada.in_ativo', true]])
            ->whereBetween('tb_retirada.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);

        $queryServico = DB::table('tb_comanda_servico as cs')
            ->select(
                'cs.id_comanda_servico as id'
                , 'se.no_servico as ds_observacao'
                , 'cl.no_cliente'
                , DB::raw('\'Serviço\' as no_tipo')
                , 'cs.created_at'
                , DB::raw('cs.vl_venda * (100 - se.nu_comissao_percentual)/100 as vl_total')
                , DB::raw('false as is_retirada')
            )
            ->join('tb_comanda as co', 'co.id_comanda', '=', 'cs.id_comanda')
            ->join('tb_cliente as cl', 'co.id_cliente', '=', 'cl.id_cliente')
            ->join('tb_servico as se', 'se.id_servico', '=', 'cs.id_servico')
            ->where('cs.id_profissional', '=', $profissional->id_profissional)
            ->whereBetween('cs.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);

        return $queryServico->union($queryRetirada)->orderBy('created_at')->paginate(self::PAGE_SIZE);
    }
}
