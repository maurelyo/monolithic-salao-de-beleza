<?php

namespace App\Http\Controllers;

use App\Comanda;
use App\ComandaServico;
use App\Profissional;
use App\Servico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ComandaServicoController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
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
            'id_servico' => ['required', 'uuid'],
            'id_profissional' => ['required', 'uuid'],
            'nu_quantidade' => ['required', 'integer'],
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Comanda  $comanda
     * @return \Illuminate\Http\Response
     */
    public function edit(Comanda $comanda)
    {
        $comandaController = new ComandaController();
        $comandaServicos = ComandaServico::select('no_servico', 'users.name as no_profissional', 'nu_quantidade')
            ->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_comanda_servico.id_profissional')
            ->join('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->where('tb_comanda_servico.id_comanda', '=', $comanda->id_comanda)->get();


        return view('comanda.create',  array_merge([
            'active' => 'tab-servico',
            'comanda' => $comanda,
            'servicos' => Servico::where('in_ativo', true)->get(),
            'profissionals' => Profissional::where('in_ativo', true)->get(),
            'comandaServicos' => $comandaServicos
        ], $comandaController->getSelectCliente()));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Comanda  $comanda
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Comanda $comanda)
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @param Comanda $comanda
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Comanda $comanda)
    {
        $this->validator($request->all())->validate();
        ComandaServico::create([
            'id_comanda' => $comanda->id_comanda,
            'id_servico' => $request->id_servico,
            'id_profissional' => $request->id_profissional,
            'nu_quantidade' => $request->nu_quantidade,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        return redirect()->route('comanda_servico.edit', $comanda);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Comanda $comanda
     * @param ComandaServico $comandaServico
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Comanda $comanda, ComandaServico $comandaServico)
    {
        ComandaServico::where('id_comanda_servico', $comandaServico->id_comanda_servico)->delete();
        return redirect()->route('comanda_servico.edit', $comanda);
    }
}
