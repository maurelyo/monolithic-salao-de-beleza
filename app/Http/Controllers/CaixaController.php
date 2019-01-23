<?php

namespace App\Http\Controllers;

use App\Caixa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CaixaController extends Controller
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
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'vl_inicial' => 'required',
            'ds_observacao' => 'required|string|max:1000',
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @param array $arrParams
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index($arrParams = array())
    {
        $caixas = Caixa::where('in_ativo', true)->whereNotNull('dt_fechamento')->get();
        return view('caixa.index', array_merge(['caixas' => $caixas], $arrParams));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('caixa.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function store(Request $request)
    {
        Caixa::create([
            'vl_inicial' => (float) substr_replace($request->vl_inicial, '.', -2, 0),
            'ds_observacao' => $request->ds_observacao,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        return $this->index();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Caixa  $caixa
     * @return \Illuminate\Http\Response
     */
    public function show(Caixa $caixa)
    {
        $caixa = Caixa::find($caixa->id_caixa);

        $entradas = DB::table('tb_comanda_pagamento')
            ->select(
                'tb_comanda_pagamento.id_comanda_pagamento'
                ,'tb_tipo_pagamento.no_tipo_pagamento'
                ,'tb_cliente.no_cliente'
                ,'tb_comanda_pagamento.created_at'
                ,'tb_comanda_pagamento.vl_pagamento'
            )
            ->leftJoin('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_pagamento.id_comanda')
            ->leftJoin('tb_cliente', 'tb_cliente.id_cliente', '=', 'tb_comanda.id_cliente')
            ->leftJoin('tb_tipo_pagamento', 'tb_tipo_pagamento.id_tipo_pagamento', '=', 'tb_comanda_pagamento.id_tipo_pagamento')
            ->where([
                ['tb_comanda.id_caixa', '=', $caixa->id_caixa],
                ['tb_comanda.in_pago', '=', true],
            ])->orderBy('tb_comanda_pagamento.created_at', 'DESC')->get();

        $saidas = DB::table('tb_retirada')
            ->select(
                'tb_retirada.id_retirada'
                ,'tb_tipo_retirada.no_tipo_retirada'
                ,'users.name'
                ,'tb_retirada.created_at'
                ,'tb_retirada.vl_total'
            )
            ->leftJoin('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_retirada.id_profissional')
            ->leftJoin('tb_tipo_retirada', 'tb_tipo_retirada.id_tipo_retirada', '=', 'tb_retirada.id_tipo_retirada')
            ->leftJoin('users', 'tb_profissional.id_usuario', '=', 'users.id')
            ->where([
                ['tb_retirada.id_caixa', '=', $caixa->id_caixa],
            ])->orderBy('tb_retirada.created_at', 'DESC')->get();

//        $comandasPagamento = DB::table('tb_comanda_pagamento')
//            ->select('id_comanda', DB::raw('SUM(vl_pagamento) as vl_total_pagamento'))
//            ->groupBy('id_comanda');
//
//        $comandas = DB::table('tb_comanda')
//            ->joinSub($comandasPagamento, 'cp', function ($join) {
//                $join->on('tb_comanda.id_comanda', '=', 'cp.id_comanda');
//            })
//            ->leftJoin('tb_cliente', 'tb_comanda.id_cliente', '=', 'tb_cliente.id_cliente')
//            ->select('id_caixa', DB::raw('SUM(vl_pagamento) as vl_total_pagamento')
//            ->where([
//                ['tb_comanda.id_caixa', '=', $caixa->id_caixa],
//                ['tb_comanda.in_pago', '=', true],
//            ])
//            ->get();
        return view('caixa.show', [
            'caixa' => $caixa,
            'entradas' => $entradas,
            'saidas' => $saidas,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Caixa  $caixa
     * @return \Illuminate\Http\Response
     */
    public function edit(Caixa $caixa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Caixa  $caixa
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Caixa $caixa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Caixa  $caixa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Caixa $caixa)
    {
        //
    }
}
