<?php

namespace App\Http\Controllers;

use App\Produto;
use App\Profissional;
use App\Retirada;
use App\Services\RetiradaService;
use App\TipoRetirada;
use App\Traits\Caixa as CaixaTrait;
use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RetiradaController extends Controller
{
    use CaixaTrait;

    /**
     * @var RetiradaService
     */
    protected $retiradaService;

    /**
     * Create a new controller instance.
     *
     * RetiradaController constructor.
     * @param RetiradaService $retiradaService
     */
    public function __construct(RetiradaService $retiradaService)
    {
        $this->middleware('auth');
        $this->retiradaService = $retiradaService;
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
            'id_tipo_retirada' => ['required', 'uuid'],
            'id_profissional' => ['nullable', 'uuid'],
            'id_produto' => ['nullable', 'uuid'],
            'vl_total' => ['required', 'string'],
            'ds_observacao' => ['required', 'string', 'min:1', 'max:1000'],
        ]);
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
            'tipoRetiradas' => TipoRetirada::where('in_ativo', true)->get(),
            'profissionals' => Profissional::where('in_ativo', true)->get(),
            'produtos' => Produto::where('in_ativo', true)->orderBy('no_produto')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        $caixa = $this->getIdCaixaAberto();
        Retirada::create([
            'id_caixa' => $caixa,
            'id_tipo_retirada' => $request->id_tipo_retirada,
            'id_profissional' => $request->id_profissional,
            'vl_total' => Utils::replaceVirgulaPonto($request->vl_total),
            'ds_observacao' => $request->ds_observacao,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        $request->session()->flash('message', ['text' => 'Cadastro realizado com sucesso!', 'class' => 'green']);
        return redirect()->route('caixa.show', $caixa);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Retirada $retirada
     * @return \Illuminate\Http\Response
     */
    public function show(Retirada $retirada)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Retirada $retirada
     * @return \Illuminate\Http\Response
     */
    public function edit(Retirada $retirada)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Retirada $retirada
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Retirada $retirada)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Retirada $retirada
     * @return \Illuminate\Http\Response
     */
    public function destroy(Retirada $retirada)
    {
        //
    }
}
