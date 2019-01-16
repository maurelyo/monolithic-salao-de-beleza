<?php

namespace App\Http\Controllers;

use App\Caixa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
     * @return \Illuminate\Http\Response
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
        $caixaAberto = Caixa::where('in_ativo', true)->whereNull('dt_fechamento')->first();
        if ($caixaAberto) {
            return $this->index(['idCaixaAberto' => $caixaAberto->id_caixa]);
        } else {
            return view('caixa.create');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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
        return view('caixa.show', ['caixa' => $caixa]);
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
