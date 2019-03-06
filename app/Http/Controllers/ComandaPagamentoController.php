<?php

namespace App\Http\Controllers;

use App\Comanda;
use App\ComandaPagamento;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ComandaPagamentoController extends Controller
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
            'id_tipo_pagamento' => ['required', 'uuid'],
            'vl_pagamento' => ['required', 'string'],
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
        ComandaPagamento::create([
            'id_comanda' => $comanda->id_comanda,
            'id_tipo_pagamento' => $request->id_tipo_pagamento,
            'vl_pagamento' => Utils::replaceVirgulaPonto($request->vl_pagamento),
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        $request->session()->flash('message', ['text' => 'Pagamento adicionado com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-pagamento']);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Comanda $comanda
     * @param ComandaPagamento $comandaPagamento
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Comanda $comanda, ComandaPagamento $comandaPagamento, Request $request)
    {
        ComandaPagamento::where('id_comanda_pagamento', $comandaPagamento->id_comanda_pagamento)->delete();
        $request->session()->flash('message', ['text' => 'Pagamento removido com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-pagamento']);
    }

    /**
     * Soma o total realizado durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalPeriodo(DateTime $dtInicial, DateTime $dtFinal): Builder
    {
        return DB::table('tb_comanda_pagamento as cp')
            ->select(DB::raw('SUM(cp.vl_pagamento) as vl_pagamento'))
            ->whereBetween('cp.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }
}
