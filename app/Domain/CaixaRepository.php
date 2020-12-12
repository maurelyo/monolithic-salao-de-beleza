<?php


namespace App\Domain;

use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Class CaixaRepository
 * @package Domain
 */
class CaixaRepository
{
    use UsuarioLogadoTrait;

    /**
     * @var ComandaRepository
     */
    private $comandaRepository;

    /**
     * CaixaRepository constructor.
     * @param ComandaRepository $comandaRepository
     */
    public function __construct(ComandaRepository $comandaRepository)
    {
        $this->comandaRepository = $comandaRepository;
    }


    /**
     * @return Builder
     */
    public function listarCaixaAntigo(): Builder
    {
        $retiradasSubQuery = DB::table('tb_retirada')
            ->select('id_caixa', DB::raw('SUM(vl_total) as vl_total_retirada'))
            ->where('in_ativo', true)
            ->groupBy('id_caixa');
        return DB::table('tb_caixa as ca')
            ->select(
                'ca.id_caixa',
                'ca.created_at',
                'ca.dt_fechamento',
                'ca.ds_observacao',
                'ca.vl_inicial',
                'ca.vl_final',
                'us.name as no_usuario',
                DB::raw('SUM(co.vl_total) as vl_total'),
                DB::raw('vl_total_retirada')
            )
            ->leftJoin('tb_comanda as co', function ($join) {
                $join->on('co.id_caixa', '=', 'ca.id_caixa')
                    ->where('co.in_ativo', true);
            })
            ->leftJoin('users as us', 'us.id', '=', 'ca.id_usuario')
            ->leftJoinSub($retiradasSubQuery, 're', function ($join) {
                $join->on('re.id_caixa', '=', 'ca.id_caixa');
            })
            ->groupBy(
                'ca.id_caixa',
                'ca.created_at',
                'ca.dt_fechamento',
                'ca.ds_observacao',
                'ca.vl_inicial',
                'ca.vl_final',
                're.vl_total_retirada',
                'us.name'
            )
            ->where(['ca.in_ativo' => true])
            ->whereNotNull('ca.dt_fechamento')
            ->orderBy('ca.updated_at', 'DESC');
    }

    /**
     * @param CaixaEntity $caixa
     * @param TipoPagamentoEntity $tipoPagamento
     * @return null|stdClass
     */
    public function getTotalPagamento(
        CaixaEntity $caixa,
        TipoPagamentoEntity $tipoPagamento = null
    ): ?stdClass {
        $comandasPagamentoSubQuery = DB::table('tb_comanda_pagamento')
            ->select('id_comanda', DB::raw('SUM(vl_pagamento) as vl_pagamento'))
            ->groupBy('id_comanda');
        if ($tipoPagamento) {
            $comandasPagamentoSubQuery->where(
                'tb_comanda_pagamento.id_tipo_pagamento',
                $tipoPagamento->id_tipo_pagamento
            );
        }

        return DB::table('tb_comanda')
            ->select(
                'id_caixa',
                DB::raw('SUM(cp.vl_pagamento) - SUM(tb_comanda.vl_troco) as vl_total_pagamento')
            )
            ->joinSub($comandasPagamentoSubQuery, 'cp', function ($join) {
                $join->on('tb_comanda.id_comanda', '=', 'cp.id_comanda');
            })
            ->groupBy('id_caixa')
            ->where([
                ['tb_comanda.id_caixa', '=', $caixa->id_caixa],
                ['tb_comanda.in_pago', '=', true],
            ])
            ->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalServicoCaixa(CaixaEntity $caixa): stdClass
    {
        return DB::table('tb_comanda_servico')
            ->select(
                DB::raw('SUM(tb_comanda_servico.nu_quantidade * tb_comanda_servico.vl_venda) as vl_total')
            )->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_servico.id_comanda')
            ->join('tb_caixa', 'tb_comanda.id_caixa', '=', 'tb_caixa.id_caixa')
            ->where([['tb_caixa.id_caixa', $caixa->id_caixa], ['tb_comanda.in_pago', true]])->first();
    }

    /**
     * @param CaixaEntity $caixa
     * @return null|stdClass
     */
    public function getTotalProdutoCaixa(CaixaEntity $caixa): stdClass
    {
        return DB::table('tb_comanda_produto')
            ->select(
                DB::raw('SUM(tb_comanda_produto.nu_quantidade * tb_comanda_produto.vl_venda) as vl_total')
            )->join('tb_produto', 'tb_produto.id_produto', '=', 'tb_comanda_produto.id_produto')
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_produto.id_comanda')
            ->join('tb_caixa', 'tb_comanda.id_caixa', '=', 'tb_caixa.id_caixa')
            ->where([['tb_caixa.id_caixa', $caixa->id_caixa], ['tb_comanda.in_pago', true]])->first();
    }

    /**
     * Retorna o total realizado por profissional nos caixas
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getServicosCaixa(DateTime $dtInicial, DateTime $dtFinal)
    {
        $servicoSubQuery = $this->comandaRepository->getTotalComissaoPeriodo($dtInicial, $dtFinal);

        return DB::table('tb_caixa as ca')
            ->select(
                'cs.id_profissional',
                'cstemp.vl_comanda_servico'
            )
            ->join('tb_comanda as co', 'co.id_caixa', '=', 'ca.id_caixa')
            ->join('tb_comanda_servico as cs', 'cs.id_comanda', '=', 'co.id_comanda')
            ->joinSub($servicoSubQuery, 'cstemp', function ($join) {
                $join->on('cs.id_profissional', '=', 'cstemp.id_profissional');
            })
            ->groupBy('cs.id_profissional', 'cstemp.vl_comanda_servico')
            ->where(['ca.in_ativo' => true])
            ->whereBetween(
                'ca.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }
}
