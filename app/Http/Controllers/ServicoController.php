<?php

namespace App\Http\Controllers;

use App\Servico;
use App\Utils\Utils;
use App\Validator\BusinessValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class ServicoController
 * @package App\Http\Controllers
 */
class ServicoController extends Controller
{
    const PAGE_SIZE = 10;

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
            'vl_venda' => ['required', 'string'],
            'vl_venda_cartao' => ['required', 'string'],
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
        $servicos = Servico::where('in_ativo', true)->orderBy('no_servico')->paginate(self::PAGE_SIZE);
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
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();
        Servico::create([
            'no_servico' => $request->no_servico,
            'vl_venda' => Utils::replaceVirgulaPonto($request->vl_venda),
            'vl_venda_cartao' => Utils::replaceVirgulaPonto($request->vl_venda_cartao),
            'nu_desconto_promocional' => $request->nu_desconto_promocional,
            'nu_duracao_aproximada' => $request->nu_duracao_aproximada,
            'nu_comissao_percentual' => $request->nu_comissao_percentual,
            'ds_observacao' => $request->ds_observacao,
        ]);
        $request->session()->flash('message', ['text' => 'Cadastro realizado com sucesso!', 'class' => 'green']);
        return redirect()->route('servico.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Servico $servico
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Servico $servico, Request $request)
    {
        Servico::where('id_servico', $servico->id_servico)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Cadastro excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('servico.index');
    }
}
