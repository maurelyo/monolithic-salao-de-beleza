<?php

namespace App\Http\Controllers;

use App\Domain\CaixaEntity;
use App\Domain\TipoPagamentoEntity;
use App\Http\Services\CaixaService;
use App\Http\Services\ComandaService;
use App\Http\Services\RetiradaService;
use App\Traits\Caixa as CaixaTrait;
use Illuminate\Http\Request;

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
     * @var RetiradaService
     */
    protected $retiradaService;

    /**
     * Create a new controller instance.
     *
     * CaixaController constructor.
     * @param CaixaService $service
     * @param ComandaService $comandaService
     * @param RetiradaService $retiradaService
     */
    public function __construct(CaixaService $service, ComandaService $comandaService, RetiradaService $retiradaService)
    {
        $this->middleware('auth');
        $this->caixaService = $service;
        $this->comandaService = $comandaService;
        $this->retiradaService = $retiradaService;
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        return view('caixa.index', [
            'caixas' => $this->caixaService->listarCaixaAntigo()->paginate(self::PAGE_SIZE),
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
        $objCaixa = $this->caixaService->cadastrar($request->all());
        $request->session()->flash('message', ['text' => 'Caixa aberto com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.show', $objCaixa);
    }

    /**
     * Display the specified resource.
     *
     * @param  CaixaEntity $caixa
     * @return \Illuminate\Http\Response
     */
    public function show(CaixaEntity $caixa)
    {
        $entradas           = $this->comandaService->listarPagamento($caixa)->paginate(self::PAGE_SIZE);
        $saidas             = $this->retiradaService->listar(['id_caixa' => $caixa->id_caixa])->get();
        $totalPagamento     = $this->caixaService->getTotalPagamento($caixa);
        $totalServico       = $this->caixaService->getTotalServicoCaixa($caixa);
        $totalProduto       = $this->caixaService->getTotalProdutoCaixa($caixa);
        $totalCartaoCredito = $this->caixaService->getTotalPagamento($caixa, TipoPagamentoEntity::ID_CARTAO_CREDITO);
        $totalCartaoDebito  = $this->caixaService->getTotalPagamento($caixa, TipoPagamentoEntity::ID_CARTAO_DEBITO);
        $totalDinheiro      = $this->caixaService->getTotalPagamento($caixa, TipoPagamentoEntity::ID_DINHEIRO);
        $totalTransferencia = $this->caixaService->getTotalPagamento($caixa, TipoPagamentoEntity::ID_TRANSFERENCIA);
        $porcentagemTipoPagamento = $this->caixaService->calcularPorcentagem(
            $totalCartaoDebito,
            $totalCartaoCredito,
            $totalDinheiro,
            $totalTransferencia
        );

        return view('caixa.show', [
            'caixa'                 => $caixa,
            'entradas'              => $entradas,
            'saidas'                => $saidas,
            'saldoSaida'            => $this->caixaService->getTotalRetirada($caixa),
            'saldo'                 => $this->caixaService->getSaldo($caixa, $totalPagamento),
            'saldoServico'          => $totalServico->vl_total ?? 0,
            'saldoProduto'          => $totalProduto->vl_total ?? 0,
            'totalCartaoCredito'    => $totalCartaoCredito->vl_total_pagamento ?? 0,
            'totalCartaoDebito'     => $totalCartaoDebito->vl_total_pagamento ?? 0,
            'totalDinheiro'         => $totalDinheiro->vl_total_pagamento ?? 0,
            'totalTransferencia'    => $totalTransferencia->vl_total_pagamento ?? 0,
            'porcCartaoCredito'     => $porcentagemTipoPagamento['totalCartaoCredito'],
            'porcCartaoDebito'      => $porcentagemTipoPagamento['totalCartaoDebito'],
            'porcDinheiro'          => $porcentagemTipoPagamento['totalDinheiro'],
            'porcTransferencia'     => $porcentagemTipoPagamento['totalTransferencia'],
        ]);
    }

    /**
     * @param CaixaEntity $caixa
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function update(CaixaEntity $caixa, Request $request)
    {
        $this->caixaService->fecharCaixa($caixa, $request->ds_observacao);
        $request->session()->flash('message', ['text' => 'Caixa fechado com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.index');
    }
}
