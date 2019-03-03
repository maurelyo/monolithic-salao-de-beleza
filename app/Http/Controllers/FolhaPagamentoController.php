<?php

namespace App\Http\Controllers;

use App\Profissional;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FolhaPagamentoController extends Controller
{
    const PAGE_SIZE = 10;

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
            'dt_inicial' => ['date', 'required'],
            'dt_final' => ['date', 'required', 'after_or_equal:dt_inicial'],
        ]);
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        return view('folha-pagamento.index', [
            'booOcultar' => true,
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function update(Request $request)
    {
        $dtInicial = DateTime::createFromFormat('d/m/Y', $request->dt_inicial);
        $dtFinal = DateTime::createFromFormat('d/m/Y', $request->dt_final);
        $this->validator(['dt_inicial' => $dtInicial, 'dt_final' => $dtFinal])->validate();
        $retiradasSubQuery = DB::table('tb_retirada as re')
            ->select('re.id_profissional', DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->where('re.in_ativo', true)
            ->whereBetween('re.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')])
            ->groupBy('id_profissional');

        $servicoSubQuery = DB::table('tb_comanda_servico')
            ->select('se.id_servico', 'id_profissional', 'nu_comissao_percentual',
                DB::raw('SUM(tb_comanda_servico.vl_venda) * (100 - se.nu_comissao_percentual)/100 as vl_comanda_servico')
            )
            ->join('tb_servico as se', 'se.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->whereBetween('tb_comanda_servico.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')])
            ->groupBy('se.id_servico', 'id_profissional', 'nu_comissao_percentual');

        $servicoPeriodoSubQuery = DB::table('tb_caixa as ca')
            ->select(
                'cs.id_profissional'
                , DB::raw('cstemp.vl_comanda_servico')
            )
            ->join('tb_comanda as co', 'co.id_caixa', '=', 'ca.id_caixa')
            ->join('tb_comanda_servico as cs', 'cs.id_comanda', '=', 'co.id_comanda')
            ->joinSub($servicoSubQuery, 'cstemp', function ($join) {
                $join->on('cs.id_profissional', '=', 'cstemp.id_profissional');
            })
            ->groupBy('cs.id_profissional', 'cstemp.vl_comanda_servico')
            ->where(['ca.in_ativo' => true])
            ->whereNotNull('ca.dt_fechamento')
            ->whereBetween('cs.created_at', [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]);

        $pagamentos = DB::table("tb_profissional as pr")
            ->select(
                'users.name as no_profissional'
                , 'pr.id_profissional'
                , 'pr.co_cnpj'
                , DB::raw('SUM(salario.vl_comanda_servico) as vl_salario')
                , DB::raw('re.vl_total_retirada as vl_retirada')
            )
            ->join('users', 'users.id', '=', 'pr.id_usuario')
            ->joinSub($servicoPeriodoSubQuery, 'salario', function ($join) {
                $join->on('pr.id_profissional', '=', 'salario.id_profissional');
            })
            ->leftJoinSub($retiradasSubQuery, 're', function ($join) {
                $join->on('re.id_profissional', '=', 'pr.id_profissional');
            })
            ->groupBy('users.name', 'pr.id_profissional', 'pr.co_cnpj', 're.vl_total_retirada')
            ->orderBy('users.name')
            ->paginate(self::PAGE_SIZE);

        return view('folha-pagamento.index', [
            'booOcultar' => false,
            'pagamentos' => $pagamentos,
            'dt_inicial' => $dtInicial,
            'dt_final' => $dtFinal,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param Profissional $profissional
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show(Profissional $profissional)
    {
//        return view('folha-pagamento.show', [
//            'profissional' => $profissional,
//        ]);
    }
}
