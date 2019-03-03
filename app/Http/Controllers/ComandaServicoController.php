<?php

namespace App\Http\Controllers;

use App\Comanda;
use App\ComandaServico;
use App\Servico;
use App\Utils\Utils;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $servico = Servico::find($request->id_servico);
        ComandaServico::create([
            'id_comanda' => $comanda->id_comanda,
            'id_servico' => $servico->id_servico,
            'id_profissional' => $request->id_profissional,
            'vl_venda' => Utils::calcularValorComDesconto($servico),
            'vl_venda_cartao' => $servico->vl_venda_cartao,
            'nu_quantidade' => $request->nu_quantidade,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        $request->session()->flash('message', ['text' => 'Serviço adicionado com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
    }


    /**
     * Remove the specified resource from storage.
     * @param Comanda $comanda
     * @param ComandaServico $comandaServico
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Comanda $comanda, ComandaServico $comandaServico, Request $request)
    {
        ComandaServico::where('id_comanda_servico', $comandaServico->id_comanda_servico)->delete();
        $request->session()->flash('message', ['text' => 'Serviço removido com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']);
    }

    /**
     * @param array $arrParams
     * @return \Illuminate\Support\Collection
     */
    public function listar(array $arrParams = array())
    {
        $query = DB::table('tb_comanda_servico as cs')
            ->select(
                'cs.id_comanda_servico'
                , 'se.no_servico'
                , 'cl.no_cliente'
                , 'cs.created_at'
                , DB::raw('cs.vl_venda * (100 - se.nu_comissao_percentual)/100 as vl_total')
            )
            ->join('tb_comanda as co', 'co.id_comanda', '=', 'cs.id_comanda')
            ->join('tb_cliente as cl', 'co.id_cliente', '=', 'cl.id_cliente')
            ->join('tb_servico as se', 'se.id_servico', '=', 'cs.id_servico');

        if (isset($arrParams['dt_inicial']) && !empty($arrParams['dt_inicial']) && $arrParams['dt_inicial'] instanceof DateTime) {
            $query->where('cs.created_at', '>=', $arrParams['dt_inicial']->format('Y-m-d 00:00:00'));
        }

        if (isset($arrParams['dt_final']) && !empty($arrParams['dt_final']) && $arrParams['dt_final'] instanceof DateTime) {
            $query->where('cs.created_at', '<=', $arrParams['dt_final']->format('Y-m-d 23:59:59'));
        }

        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $query->where('cs.id_profissional', '=', $arrParams['id_profissional']);
        }

        return $query->get();
    }
}
