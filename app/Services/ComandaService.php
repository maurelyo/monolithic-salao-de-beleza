<?php

namespace App\Services;


use App\Caixa;
use App\TipoPagamento;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Class ComandaService
 * @package App\Services
 */
class ComandaService
{
    const PAGE_SIZE = 10;

    /**
     * Lista os pagamentos realizados nas comandas *finalizadas* para o caixa atual.
     * Quando pagamento realizado com dinheiro subtrai o valor do troco (se houver) da comanda.
     *
     * @param Caixa $caixa
     * @return LengthAwarePaginator
     */
    public function listarPagamento(Caixa $caixa): LengthAwarePaginator
    {
        return DB::table('tb_comanda_pagamento as cp')
            ->select(
                'co.id_comanda'
                , 'tp.no_tipo_pagamento'
                , 'cli.no_cliente'
                , DB::raw('MAX(cp.created_at) as created_at')
                , DB::raw('CASE WHEN
                        tp.id_tipo_pagamento = \'' . TipoPagamento::ID_DINHEIRO . '\' THEN
                        SUM(cp.vl_pagamento) - co.vl_troco
                    ELSE
                        SUM(cp.vl_pagamento)
                    END as vl_pagamento
                ')
            )
            ->leftJoin('tb_comanda as co', 'co.id_comanda', '=', 'cp.id_comanda')
            ->leftJoin('tb_cliente as cli', 'cli.id_cliente', '=', 'co.id_cliente')
            ->leftJoin('tb_tipo_pagamento as tp', 'tp.id_tipo_pagamento', '=', 'cp.id_tipo_pagamento')
            ->groupBy('co.id_comanda', 'tp.no_tipo_pagamento', 'cli.no_cliente', 'vl_troco',
                'tp.id_tipo_pagamento')
            ->where([
                ['co.id_caixa', '=', $caixa->id_caixa],
                ['co.in_pago', '=', true],
            ])->orderBy('created_at', 'DESC')->paginate(self::PAGE_SIZE);
    }
}