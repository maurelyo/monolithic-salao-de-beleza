<?php

namespace App\Http\Controllers;

use App\Comanda;
use App\ComandaServico;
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
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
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
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
    }
}
