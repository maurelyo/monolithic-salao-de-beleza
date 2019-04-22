<?php

namespace App\Http\Controllers;

use App\Domain\RetiradaEntity;
use App\Http\Services\ProdutoService;
use App\Http\Services\ProfissionalService;
use App\Http\Services\RetiradaService;
use App\Http\Services\TipoRetiradaService;
use App\Traits\Caixa as CaixaTrait;
use Illuminate\Http\Request;

class RetiradaController extends Controller
{
    use CaixaTrait;

    /**
     * @var RetiradaService
     */
    protected $retiradaService;

    /**
     * @var ProfissionalService
     */
    protected $profissionalService;

    /**
     * @var ProdutoService
     */
    protected $produtoService;

    /**
     * @var TipoRetiradaService
     */
    protected $tipoRetiradaService;

    /**
     * Create a new controller instance.
     *
     * RetiradaController constructor.
     * @param RetiradaService $retiradaService
     * @param ProfissionalService $profissionalService
     * @param ProdutoService $produtoService
     * @param TipoRetiradaService $tipoRetiradaService
     */
    public function __construct(RetiradaService $retiradaService,
                                ProfissionalService $profissionalService,
                                ProdutoService $produtoService,
                                TipoRetiradaService $tipoRetiradaService
    ) {
        $this->middleware('auth');
        $this->retiradaService = $retiradaService;
        $this->profissionalService = $profissionalService;
        $this->produtoService = $produtoService;
        $this->tipoRetiradaService = $tipoRetiradaService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('retirada.create', [
            'tipoRetiradas' => $this->tipoRetiradaService->listar()->get(),
            'profissionals' => $this->profissionalService->listar(true)->get(),
            'produtos' => $this->produtoService->listar()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->retiradaService->cadastrar($request->all());
        $request->session()->flash('message', ['text' => 'Retirada realizada com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.show', $this->getIdCaixaAberto());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Domain\RetiradaEntity $retirada
     * @return \Illuminate\Http\Response
     */
    public function show(RetiradaEntity $retirada)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Domain\RetiradaEntity $retirada
     * @return \Illuminate\Http\Response
     */
    public function edit(RetiradaEntity $retirada)
    {
        return view('retirada.create', [
            'tipoRetiradas' => $this->tipoRetiradaService->listar()->get(),
            'profissionals' => $this->profissionalService->listar(true)->get(),
            'produtos' => $this->produtoService->listar()->get(),
            'retitrada' => $retirada
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param RetiradaEntity $retirada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, RetiradaEntity $retirada)
    {
        $this->retiradaService->atualizar($retirada->id_retirada, $request->all());
        $request->session()->flash('message', ['text' => 'Retirada atualizada com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.show', $this->getIdCaixaAberto());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param RetiradaEntity $retirada
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(RetiradaEntity $retirada, Request $request)
    {
        $this->retiradaService->deletar($retirada->id_retirada);
        $request->session()->flash('message', ['text' => 'Retirada excluída com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.show', $this->getIdCaixaAberto());
    }
}
