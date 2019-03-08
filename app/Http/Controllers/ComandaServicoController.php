<?php

namespace App\Http\Controllers;

use App\Comanda;
use App\ComandaServico;
use App\Profissional;
use App\Servico;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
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
     * Soma o total produzido por apenas um profissional durante o periodo
     * @param Profissional $profissional
     * @param DateTime|null $dtInicial
     * @param DateTime|null $dtFinal
     * @return mixed
     */
    public function getTotalProfissional(Profissional $profissional,
                                         DateTime $dtInicial = null,
                                         DateTime $dtFinal = null): ?string
    {
        $query = DB::table('tb_comanda_servico as cs')
            ->select(DB::raw('SUM(cs.vl_venda * (100 - se.nu_comissao_percentual)/100) as vl_total'))
            ->join('tb_servico as se', 'se.id_servico', '=', 'cs.id_servico')
            ->where('cs.id_profissional', '=', $profissional->id_profissional);


        if (isset($dtInicial) && !empty($dtInicial) && $dtInicial instanceof DateTime) {
            $query->where('cs.created_at', '>=', $dtInicial->format('Y-m-d 00:00:00'));
        }

        if (isset($dtFinal) && !empty($dtFinal) && $dtFinal instanceof DateTime) {
            $query->where('cs.created_at', '<=', $dtFinal->format('Y-m-d 23:59:59'));
        }

        return $query->first()->vl_total;
    }

    /**
     * Soma o total das comissões de todos os profissionais durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalComissaoPeriodo(DateTime $dtInicial, DateTime $dtFinal): Builder
    {
        return DB::table('tb_comanda_servico as cser')
            ->select(
                'se.id_servico', 'id_profissional', 'nu_comissao_percentual',
                DB::raw('SUM(cser.vl_venda) * (100 - se.nu_comissao_percentual)/100 as vl_comanda_servico')
            )
            ->join('tb_servico as se', 'se.id_servico', '=', 'cser.id_servico')
            ->whereBetween('cser.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            )
            ->groupBy('se.id_servico', 'id_profissional', 'nu_comissao_percentual');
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
        return DB::table('tb_comanda_servico as cser')
            ->select(DB::raw('SUM(cser.vl_venda) as vl_comanda_servico'))
            ->whereBetween('cser.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }
}
