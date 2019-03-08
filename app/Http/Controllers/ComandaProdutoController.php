<?php

namespace App\Http\Controllers;

use App\Comanda;
use App\ComandaProduto;
use App\Produto;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ComandaProdutoController extends Controller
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
            'id_produto' => ['required', 'uuid'],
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
        $produto = Produto::find($request->id_produto);
        ComandaProduto::create([
            'id_comanda' => $comanda->id_comanda,
            'id_produto' => $produto->id_produto,
            'id_profissional' => $request->id_profissional,
            'vl_venda' =>  Utils::calcularValorComDesconto($produto),
            'vl_venda_cartao' => $produto->vl_venda_cartao,
            'nu_quantidade' => $request->nu_quantidade,
            'id_usuario' => Auth::user()->getAuthIdentifier(),
        ]);
        $request->session()->flash('message', ['text' => 'Produto adicionado com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-produto']);
    }


    /**
     * Remove the specified resource from storage.
     * @param Comanda $comanda
     * @param ComandaProduto $comandaProduto
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Comanda $comanda, ComandaProduto $comandaProduto, Request $request)
    {
        ComandaProduto::where('id_comanda_produto', $comandaProduto->id_comanda_produto)->delete();
        $request->session()->flash('message', ['text' => 'Produto removido com sucesso!', 'class' => 'green']);
        return redirect()->route('comanda.edit', [$comanda, 'tab_active' => 'tab-produto']);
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
        return DB::table('tb_comanda_produto as cp')
            ->select(DB::raw('SUM(cp.vl_venda) as vl_comanda_produto'))
            ->whereBetween('cp.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }
}
