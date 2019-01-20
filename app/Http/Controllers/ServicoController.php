<?php

namespace App\Http\Controllers;

use App\Servico;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class ServicoController
 * @package App\Http\Controllers
 */
class ServicoController extends Controller
{
    /**
     * @var BusinessValidator
     */
    private $businessValidator;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->businessValidator = new BusinessValidator();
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
            'no_servico' => ['required', 'string', 'max:200', 'unique:tb_servico'],
            'vl_venda' => ['required', 'numeric'],
            'vl_venda_cartao' => ['required', 'numeric'],
            'nu_desconto_promocional' => ['integer', 'nullable'],
            'nu_duracao_aproximada' => ['integer', 'nullable'],
            'nu_comissao_percentual' => ['required', 'integer'],
            'ds_observacao' => ['string', 'max:500', 'nullable'],
        ]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $servicos = Servico::where('in_ativo', true)->get();
        return view('servico.index', ['servicos' => $servicos]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('servico.create');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        Servico::create([
            'no_servico' => $request->no_servico,
            'vl_venda' => (float) substr_replace($request->vl_venda, '.', -2, 0),
            'vl_venda_cartao' => (float) substr_replace($request->vl_venda_cartao, '.', -2, 0),
            'nu_desconto_promocional' => $request->nu_desconto_promocional,
            'nu_duracao_aproximada' => $request->nu_duracao_aproximada,
            'nu_comissao_percentual' => $request->nu_comissao_percentual,
            'ds_observacao' => $request->ds_observacao,
        ]);
        return redirect()->route('servico.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Servico $servico
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Servico $servico)
    {
        Servico::where('id_servico', $servico->id_servico)->update(['in_ativo' => false]);
        return redirect()->route('servico.index');
    }
}
