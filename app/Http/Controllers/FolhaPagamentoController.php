<?php

namespace App\Http\Controllers;

use App\Domain\ProfissionalEntity;
use App\Http\Services\ComandaService;
use App\Http\Services\FolhaPagamentoService;
use App\Http\Services\RetiradaService;
use App\Utils\Utils;
use DateTime;
use Illuminate\Http\Request;

class FolhaPagamentoController extends Controller
{
    const PAGE_SIZE = 10;

    /**
     * @var RetiradaService
     */
    private $retiradaService;

    /**
     * @var ComandaService
     */
    private $comandaService;

    /**
     * @var FolhaPagamentoService
     */
    private $folhaPagamentoService;

    /**
     * Create a new controller instance.
     *
     * FolhaPagamentoController constructor.
     * @param RetiradaService $retiradaService
     * @param ComandaService $comandaService
     * @param FolhaPagamentoService $folhaPagamentoService
     */
    public function __construct(RetiradaService $retiradaService,
                                ComandaService $comandaService,
                                FolhaPagamentoService $folhaPagamentoService)
    {
        $this->middleware('auth');
        $this->retiradaService = $retiradaService;
        $this->comandaService = $comandaService;
        $this->folhaPagamentoService = $folhaPagamentoService;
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

        $folhaPagamento = $this->folhaPagamentoService->getFolhaPagamento($dtInicial, $dtFinal);
        $comandas = $this->comandaService->getTotalPeriodo($dtInicial, $dtFinal);
        $retiradas = $this->retiradaService->getTotalPeriodo($dtInicial, $dtFinal);
        $servicos = $this->comandaService->getTotalServicoPeriodo($dtInicial, $dtFinal);
        $produtos = $this->comandaService->getTotalProdutoPeriodo($dtInicial, $dtFinal);
//        $pagamentos = $this->comandaService->getTotalPagamentoPeriodo($dtInicial, $dtFinal);
        $vlTotalComanda = $this->folhaPagamentoService->getTotalFloat($comandas->get(), 'vl_total');
//        $vlTotalPagamento = $this->getTotalFloat($pagamentos->get(), 'vl_pagamento');
        $vlTotalServico = $this->folhaPagamentoService->getTotalFloat($servicos->get(), 'vl_comanda_servico');
        $vlTotalProduto = $this->folhaPagamentoService->getTotalFloat($produtos->get(), 'vl_comanda_produto');
        $vlTotalRetirada = $this->folhaPagamentoService->getTotalFloat($retiradas, 'vl_total_retirada');
        $vlTotalSalario = $this->folhaPagamentoService->getTotalFloat($folhaPagamento->get(), 'vl_salario_liquido');

        return view('folha-pagamento.index', [
            'booOcultar' => false,
            'dtInicial' => $dtInicial,
            'dtFinal' => $dtFinal,
            'retiradas' => $retiradas,
            'pagamentos' => $folhaPagamento->paginate(self::PAGE_SIZE),
            'vlTotalPagamento' => Utils::money($vlTotalComanda),
            'vlTotalServico' => Utils::money($vlTotalServico),
            'vlTotalProduto' => Utils::money($vlTotalProduto),
            'vlTotalTaxa' => Utils::money($vlTotalComanda - $vlTotalServico - $vlTotalProduto),
            'vlTotalRetirada' => Utils::money($vlTotalRetirada),
            'vlTotalSalario' => Utils::money($vlTotalSalario),
            'vlDisponivel' => Utils::money($vlTotalComanda - $vlTotalRetirada),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param ProfissionalEntity $profissional
     * @param string $dtInicial
     * @param string $dtFinal
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show(ProfissionalEntity $profissional, string $dtInicial, string $dtFinal)
    {
        $dtInicial = DateTime::createFromFormat('Y-m-d', $dtInicial);
        $dtFinal = DateTime::createFromFormat('Y-m-d', $dtFinal);

        return view('folha-pagamento.show', [
            'profissional' => $profissional,
            'lancamentos' => $this->folhaPagamentoService->listarLancamentosMensais($profissional, $dtInicial, $dtFinal)->paginate(self::PAGE_SIZE),
            'totalServico' => $this->comandaService->getTotalProfissional($profissional, $dtInicial, $dtFinal),
            'totalRetirada' => $this->retiradaService->getTotalProfissional($profissional, $dtInicial, $dtFinal),
            'dtInicial' => $dtInicial,
            'dtFinal' => $dtFinal,
        ]);
    }
}
