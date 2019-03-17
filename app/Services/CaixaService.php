<?php

namespace App\Services;


use Illuminate\Support\Facades\DB;

/**
 * Class CaixaService
 * @package App\Services
 */
class CaixaService
{
    const PAGE_SIZE = 10;

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function listarCaixaAntigo()
    {
        $retiradasSubQuery = DB::table('tb_retirada')
            ->select('id_caixa', DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->where('in_ativo', true)
            ->groupBy('id_caixa');
        return DB::table('tb_caixa as ca')
            ->select('ca.id_caixa', 'ca.created_at', 'ca.dt_fechamento', 'ca.ds_observacao', 'ca.vl_inicial',
                'ca.vl_final', 'us.name as no_usuario'
                , DB::raw('SUM(co.vl_total) as vl_total')
                , DB::raw('vl_total_retirada')
            )
            ->leftJoin('tb_comanda as co', function ($join) {
                $join->on('co.id_caixa', '=', 'ca.id_caixa')
                    ->where('co.in_ativo', true);
            })
            ->leftJoin('users as us', 'us.id', '=', 'ca.id_usuario')
            ->leftJoinSub($retiradasSubQuery, 're', function ($join) {
                $join->on('re.id_caixa', '=', 'ca.id_caixa');
            })
            ->groupBy('ca.id_caixa', 'ca.created_at', 'ca.dt_fechamento', 'ca.ds_observacao', 'ca.vl_inicial',
                'ca.vl_final', 're.vl_total_retirada', 'us.name')
            ->where(['ca.in_ativo' => true])
            ->whereNotNull('ca.dt_fechamento')
            ->orderBy('ca.updated_at', 'DESC')
            ->paginate(self::PAGE_SIZE);
    }

}