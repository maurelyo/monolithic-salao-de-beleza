<?php

namespace App\Http\Controllers;

use App\Produto;
use App\Profissional;
use App\Retirada;
use App\TipoRetirada;
use App\Traits\Caixa as CaixaTrait;
use App\Utils\Utils;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RetiradaController extends Controller
{
    use CaixaTrait;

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

    /**
     * @param array $arrParams
     * @return \Illuminate\Support\Collection
     */
    public function listar(array $arrParams = array()): Collection
    {
        $query = DB::table('tb_retirada')
            ->select(
                'tb_retirada.id_retirada'
                , DB::raw('
                    CASE WHEN 
                        tb_retirada.id_profissional IS NULL THEN
                        tb_tipo_retirada.no_tipo_retirada
                    ELSE
                        CONCAT (tb_tipo_retirada.no_tipo_retirada, \' (\', users.name, \')\')
                    END as no_tipo_retirada
                ')
                , 'tb_retirada.ds_observacao'
                , 'tb_retirada.created_at'
                , 'tb_retirada.vl_total'
            )
            ->leftJoin('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_retirada.id_profissional')
            ->leftJoin('tb_tipo_retirada', 'tb_tipo_retirada.id_tipo_retirada', '=', 'tb_retirada.id_tipo_retirada')
            ->leftJoin('users', 'tb_profissional.id_usuario', '=', 'users.id');

        if (isset($arrParams['id_caixa']) && !empty($arrParams['id_caixa'])) {
            $query->where('tb_retirada.id_caixa', '=', $arrParams['id_caixa']);
        }

        if (isset($arrParams['dt_inicial']) && !empty($arrParams['dt_inicial']) && $arrParams['dt_inicial'] instanceof DateTime) {
            $query->where('tb_retirada.created_at', '>=', $arrParams['dt_inicial']->format('Y-m-d 00:00:00'));
        }

        if (isset($arrParams['dt_final']) && !empty($arrParams['dt_final']) && $arrParams['dt_final'] instanceof DateTime) {
            $query->where('tb_retirada.created_at', '<=', $arrParams['dt_final']->format('Y-m-d 23:59:59'));
        }

        if (isset($arrParams['id_profissional']) && !empty($arrParams['id_profissional'])) {
            $query->where('tb_retirada.id_profissional', '=', $arrParams['id_profissional']);
        }

        return $query->orderBy('tb_retirada.created_at', 'DESC')->get();
    }

    /**
     * @param Profissional $profissional
     * @param DateTime|null $dtInicial
     * @param DateTime|null $dtFinal
     * @return mixed
     */
    public function getTotalProfissional(Profissional $profissional,
                                         DateTime $dtInicial = null,
                                         DateTime $dtFinal = null): ?string
    {
        $query = DB::table('tb_retirada as re')
            ->select(DB::raw('SUM(re.vl_total) as vl_total'))
            ->where('re.id_profissional', '=', $profissional->id_profissional);


        if (isset($dtInicial) && !empty($dtInicial) && $dtInicial instanceof DateTime) {
            $query->where('re.created_at', '>=', $dtInicial->format('Y-m-d 00:00:00'));
        }

        if (isset($dtFinal) && !empty($dtFinal) && $dtFinal instanceof DateTime) {
            $query->where('re.created_at', '<=', $dtFinal->format('Y-m-d 23:59:59'));
        }

        return $query->first()->vl_total;
    }

    /**
     * Soma o total por todos os profissionais durante o período retorna querybuilder
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalProfissionais(DateTime $dtInicial, DateTime $dtFinal): Builder
    {
        return DB::table('tb_retirada as re')
            ->select('re.id_profissional', DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->where('re.in_ativo', true)
            ->whereBetween(
                're.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            )
            ->groupBy('id_profissional');
    }

    /**
     * Soma o total durante o período agrupado por Tipo de Retirada
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Support\Collection
     */
    public function getTotalPeriodo(DateTime $dtInicial, DateTime $dtFinal): Collection
    {
        return DB::table('tb_retirada as re')
            ->select(
                'tr.id_tipo_retirada'
                , 'tr.no_tipo_retirada'
                , DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->join('tb_tipo_retirada as tr', 'tr.id_tipo_retirada', '=', 're.id_tipo_retirada')
            ->where('re.in_ativo', true)
            ->whereBetween(
                're.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            )
            ->groupBy('tr.id_tipo_retirada', 'tr.no_tipo_retirada')->get();
    }
}
