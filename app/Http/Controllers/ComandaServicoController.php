<?php

namespace App\Http\Controllers;

use App\Domain\ComandaEntity;
use App\Domain\ComandaServicoEntity;
use App\Domain\ServicoEntity;
use App\Http\Services\ComandaService;
use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ComandaServicoController extends Controller
{
    /**
     * @var ComandaService
     */
    private $comandaService;

    /**
     * Create a new controller instance.
     *
     * ComandaServicoController constructor.
     * @param ComandaService $comandaService
     */
    public function __construct(ComandaService $comandaService)
    {
        $this->middleware('auth');
        $this->comandaService = $comandaService;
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
     * @param ComandaEntity $comanda
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, ComandaEntity $comanda)
    {
        $this->validator($request->all())->validate();
        $servico = ServicoEntity::find($request->id_servico);
        ComandaServicoEntity::create([
            'id_comanda' => $comanda->id_comanda,
            'id_servico' => $servico->id_servico,
            'id_profissional' => $request->id_profissional,
            'vl_venda' => Utils::calcularValorComDesconto($servico),
            'vl_venda_cartao' => $servico->vl_venda_cartao,
            'nu_quantidade' => $request->nu_quantidade,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
            'nu_comissao_percentual' => $servico->nu_comissao_percentual,
            'nu_desconto_promocional' => $servico->nu_desconto_promocional,
        ]);
        $request->session()->flash('message', ['text' => 'Serviço adicionado com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
    }


    /**
     * Remove the specified resource from storage.
     * @param ComandaEntity $comanda
     * @param ComandaServicoEntity $comandaServico
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ComandaEntity $comanda, ComandaServicoEntity $comandaServico, Request $request)
    {
        ComandaServicoEntity::where('id_comanda_servico', $comandaServico->id_comanda_servico)->delete();
        $request->session()->flash('message', ['text' => 'Serviço removido com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
    }

    /**
     * @param ComandaEntity $comanda
     * @return mixed
     */
    public function show(ComandaEntity $comanda)
    {
        return $this->comandaService->listarComandaServico($comanda)->get();
    }
}
