<?php

namespace App\Http\Controllers;

use App\Http\Services\ServicoService;
use App\Domain\ServicoEntity;
use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Class ServicoController
 * @package App\Http\Controllers
 */
class ServicoController extends Controller
{
    const PAGE_SIZE = 10;

    /**
     * @var ServicoService
     */
    protected $servicoService;

    /**
     * Create a new controller instance.
     *
     * ServicoController constructor.
     * @param ServicoService $servicoService
     */
    public function __construct(ServicoService $servicoService)
    {
        $this->middleware('auth');
        $this->servicoService = $servicoService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $servicos = ServicoEntity::where('in_ativo', true)->orderBy('no_servico')->paginate(self::PAGE_SIZE);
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
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->servicoService->cadastrar($request->all());
        $request->session()->flash('message', ['text' => 'Serviço cadastrado com sucesso!', 'class' => 'green']);
        return redirect()->route('servico.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param ServicoEntity $servico
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ServicoEntity $servico, Request $request)
    {
        ServicoEntity::where('id_servico', $servico->id_servico)->update(['in_ativo' => false]);
        $request->session()->flash('message', ['text' => 'Serviço excluído com sucesso!', 'class' => 'green']);
        return redirect()->route('servico.index');
    }

    /**
     * @param ServicoEntity $servico
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(ServicoEntity $servico)
    {
        return view('servico.create', ['servico' => $servico]);
    }

    /**
     * @param Request $request
     * @param ServicoEntity $servico
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, ServicoEntity $servico)
    {
        $this->validatorUpdate($request, $servico)->validate();
        ServicoEntity::where('id_servico', $servico->id_servico)
            ->update([
                'no_servico' => $request->no_servico,
                'vl_venda' => Utils::replaceVirgulaPonto($request->vl_venda),
                'vl_venda_cartao' => Utils::replaceVirgulaPonto($request->vl_venda_cartao),
                'nu_desconto_promocional' => $request->nu_desconto_promocional,
                'nu_duracao_aproximada' => $request->nu_duracao_aproximada,
                'nu_comissao_percentual' => $request->nu_comissao_percentual,
                'ds_observacao' => $request->ds_observacao,
            ]);
        $request->session()->flash('message', ['text' => 'Serviço atualizado com sucesso!', 'class' => 'green']);
        return redirect()->route('servico.index');
    }

    /**
     * @param Request $request
     * @param ServicoEntity $servico
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validatorUpdate(Request $request, ServicoEntity $servico)
    {
        return Validator::make($request->all(), [
            'no_servico' => [
                Rule::unique('tb_servico')->ignore($servico->id_servico, 'id_servico'),
                'required', 'string', 'max:200'
            ],
            'vl_venda' => ['required', 'string'],
            'vl_venda_cartao' => ['required', 'string'],
            'nu_desconto_promocional' => ['integer', 'nullable'],
            'nu_duracao_aproximada' => ['integer', 'nullable'],
            'nu_comissao_percentual' => ['required', 'integer'],
            'ds_observacao' => ['string', 'max:500', 'nullable'],
        ]);
    }
}
