<?php

namespace App\Http\Controllers;

use App\Domain\ClienteEntity;
use App\Domain\EncaixeEntity;
use App\Domain\ServicoEntity;
use App\Http\Services\EncaixeService;
use App\Http\Services\ProfissionalService;
use Illuminate\Http\Request;

class EncaixeController extends Controller
{
    /**
     * @var EncaixeService
     */
    protected $encaixeService;
    /**
     * @var ProfissionalService
     */
    protected $profissionalService;

    /**
     * Create a new controller instance.
     *
     * CaixaController constructor.
     * @param EncaixeService $service
     */
    public function __construct(EncaixeService $service, ProfissionalService $profissionalService)
    {
        $this->middleware('auth');
        $this->encaixeService = $service;
        $this->profissionalService = $profissionalService;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View,
     */
    public function create()
    {
        return view('encaixe.create', [
            'clientes' => ClienteEntity::where('in_ativo', true)->orderBy('no_cliente')->get(),
            'profissionals' => $this->profissionalService->listar(true)->get(),
            'servicos' => ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->get(),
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
        $this->encaixeService->cadastrar($request->all());
        $request->session()->flash('message', ['text' => 'Encaixe cadastrado com sucesso!', 'class' => 'green']);
        return redirect()->route('agenda.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\EncaixeEntity  $encaixe
     * @return \Illuminate\Http\Response
     */
    public function show(EncaixeEntity $encaixe)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\EncaixeEntity  $encaixe
     * @return \Illuminate\Http\Response
     */
    public function edit(EncaixeEntity $encaixe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Domain\EncaixeEntity  $encaixe
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, EncaixeEntity $encaixe)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\EncaixeEntity  $encaixe
     * @return \Illuminate\Http\Response
     */
    public function destroy(EncaixeEntity $encaixe)
    {
        //
    }
}
