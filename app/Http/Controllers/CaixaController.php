<?php

namespace App\Http\Controllers;

use App\Domain\CaixaEntity;
use App\Domain\ComandaEntity;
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
        $entradas = $this->comandaService->listarPagamento($caixa);
        $saidas = $this->retiradaService->listar(['id_caixa' => $caixa->id_caixa]);
        $totalPagamento = $this->caixaService->getTotalPagamento($caixa);
        $totalServico = $this->caixaService->getTotalServicoCaixa($caixa);
        $totalProduto = $this->caixaService->getTotalProdutoCaixa($caixa);

        return view('caixa.show', [
            'caixa' => $caixa,
            'entradas' => $entradas,
            'saidas' => $saidas,
            'saldoSaida' => $this->caixaService->getTotalRetirada($caixa),
            'saldo' => $this->caixaService->getSaldo($caixa, $totalPagamento),
            'saldoServico' => $totalServico ? $totalServico->vl_total : 0,
            'saldoProduto' => $totalProduto ? $totalProduto->vl_total : 0,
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
        $request->validate([
            'ds_observacao' => ['nullable', 'string', 'max:1000'],
        ]);
        $comanda = ComandaEntity::where(['id_caixa' => $caixa->id_caixa, 'in_pago' => false])->count();
        if ($comanda) {
            $request->session()->flash('message', ['text' => 'Finalize todas as comandas do caixa e tente novamente!', 'class' => 'red']);
            return redirect()->route('comanda.index');
        }
        $caixa->ds_observacao = trim($caixa->ds_observacao . ' ' . $request->ds_observacao);
        $caixa->vl_final = $this->caixaService->getSaldo($caixa);
        $caixa->dt_fechamento = new \DateTime();
        $caixa->save();
        $request->session()->flash('message', ['text' => 'Caixa fechado com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.index');
    }
}
