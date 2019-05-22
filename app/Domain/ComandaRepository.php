<?php


namespace App\Domain;


use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use DateTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Class ComandaRepository
 * @package Domain
 */
class ComandaRepository
{
    use UsuarioLogadoTrait;

    /**
     * @param CaixaEntity $caixa
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarPagamento(CaixaEntity $caixa)
    {
        return DB::table('tb_comanda_pagamento as cp')
            ->select(
                'co.id_comanda'
                , 'tp.no_tipo_pagamento'
                , 'cli.no_cliente'
                , DB::raw('MAX(cp.created_at) as created_at')
                , DB::raw('CASE WHEN
                        tp.id_tipo_pagamento = \'' . TipoPagamentoEntity::ID_DINHEIRO . '\' THEN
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
            ])
            ->orderBy('created_at', 'DESC');
    }

    /**
     * Soma o total produzido por apenas um profissional durante o periodo
     *
     * @param ProfissionalEntity $profissional
     * @param DateTime|null $dtInicial
     * @param DateTime|null $dtFinal
     * @return mixed
     */
    public function getTotalProfissional(ProfissionalEntity $profissional,
                                         DateTime $dtInicial = null,
                                         DateTime $dtFinal = null): ?string
    {
        $query = DB::table('tb_comanda_servico as cs')
            ->select(DB::raw('SUM(cs.vl_venda * (100 - se.nu_comissao_percentual)/100) as vl_total'))
            ->join('tb_servico as se', 'se.id_servico', '=', 'cs.id_servico')
            ->join('tb_comanda as com', 'com.id_comanda', '=', 'cs.id_comanda')
            ->join('tb_caixa as cax', 'com.id_caixa', '=', 'cax.id_caixa')
            ->where('cs.id_profissional', '=', $profissional->id_profissional);


        if (isset($dtInicial) && !empty($dtInicial) && $dtInicial instanceof DateTime) {
            $query->where('cax.created_at', '>=', $dtInicial->format('Y-m-d 00:00:00'));
        }

        if (isset($dtFinal) && !empty($dtFinal) && $dtFinal instanceof DateTime) {
            $query->where('cax.created_at', '<=', $dtFinal->format('Y-m-d 23:59:59'));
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
    public function getTotalComissaoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return DB::table('tb_comanda_servico as cser')
            ->select(
                'se.id_servico', 'id_profissional', 'nu_comissao_percentual',
                DB::raw('SUM(cser.vl_venda) * (100 - se.nu_comissao_percentual)/100 as vl_comanda_servico')
            )
            ->join('tb_servico as se', 'se.id_servico', '=', 'cser.id_servico')
            ->join('tb_comanda as com', 'com.id_comanda', '=', 'cser.id_comanda')
            ->join('tb_caixa as cax', 'com.id_caixa', '=', 'cax.id_caixa')
            ->whereBetween('cax.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            )
            ->groupBy('se.id_servico', 'id_profissional', 'nu_comissao_percentual');
    }

    /**
     * Soma o valor total realizado em serviços durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalServicoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return DB::table('tb_comanda_servico as cser')
            ->select(
                DB::raw('SUM(cser.nu_quantidade * cser.vl_venda) as vl_comanda_servico')
            )
            ->join('tb_comanda as com', 'com.id_comanda', '=', 'cser.id_comanda')
            ->join('tb_caixa as cax', 'com.id_caixa', '=', 'cax.id_caixa')
            ->whereBetween('cax.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }

    /**
     * Soma o valor total de produtos vendidos durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalProdutoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return DB::table('tb_comanda_produto as cp')
            ->select(DB::raw('SUM(cp.vl_venda) as vl_comanda_produto'))
            ->join('tb_comanda as com', 'com.id_comanda', '=', 'cp.id_comanda')
            ->join('tb_caixa as cax', 'com.id_caixa', '=', 'cax.id_caixa')
            ->whereBetween('cax.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }

    /**
     * Soma o valor total recebido durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalPagamentoPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return DB::table('tb_comanda_pagamento as cp')
            ->select(DB::raw('SUM(cp.vl_pagamento) - SUM(com.vl_troco) as vl_pagamento'))
            ->join('tb_comanda as com', 'com.id_comanda', '=', 'cser.id_comanda')
            ->join('tb_caixa as cax', 'com.id_caixa', '=', 'cax.id_caixa')
            ->whereBetween('cax.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }

    /**
     * Soma o valor total do fechamento das comandas durante o período
     *
     * @param DateTime $dtInicial
     * @param DateTime $dtFinal
     * @return \Illuminate\Database\Query\Builder
     */
    public function getTotalPeriodo(DateTime $dtInicial, DateTime $dtFinal)
    {
        return DB::table('tb_comanda as c')
            ->select(DB::raw('SUM(c.vl_total) as vl_total'))
            ->join('tb_caixa as cax', 'c.id_caixa', '=', 'cax.id_caixa')
            ->whereBetween('cax.created_at',
                [$dtInicial->format('Y-m-d 00:00:00'), $dtFinal->format('Y-m-d 23:59:59')]
            );
    }

    /**
     * @param array $arrParams
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar(array $arrParams = array())
    {
        $query = DB::table('tb_comanda as c')
            ->select(
                'c.in_pago_cartao'
                , 'c.vl_total'
                , 's.no_servico'
                , 'p.no_produto'
                , 'tp.no_tipo_pagamento'
                , 'tp.no_tipo_pagamento'
                , 'u.name as no_profissional'
                , 'c.updated_at'
            )
            ->leftJoin('tb_comanda_servico as cs', 'cs.id_comanda', '=', 'c.id_comanda')
            ->leftJoin('tb_servico as s', 'cs.id_servico', '=', 's.id_servico')
            ->join('tb_profissional as pro', 'pro.id_profissional', '=', 'cs.id_profissional')
            ->join('tb_usuario as u', 'u.id', '=', 'pro.id_usuario')
            ->leftJoin('tb_comanda_pagamento as cp', 'cp.id_comanda', '=', 'c.id_comanda')
            ->leftJoin('tb_tipo_pagamento as tp', 'tp.id_tipo_pagamento', '=', 'cp.id_tipo_pagamento')
            ->leftJoin('tb_comanda_produto as cpr', 'cpr.id_comanda', '=', 'c.id_comanda')
            ->leftJoin('tb_produto as p', 'cpr.id_produto', '=', 'p.id_produto')
            ->where('c.in_pago', '=', true)
            ->where('c.in_ativo', '=', true)
            ->orderBy('c.in_pago')
            ->orderBy('c.updated_at', 'DESC');


        if (isset($arrParams['id_cliente']) && !empty($arrParams['id_cliente'])) {
            $query->where('c.id_cliente', '=', $arrParams['id_cliente']);
        }

        return $query;
    }

    /**
     * @param ComandaEntity $comanda
     * @return Builder
     */
    public function listarComandaServico(ComandaEntity $comanda)
    {
        return ComandaServicoEntity::select(
            'id_comanda_servico'
            , 'no_servico as no_produto'
            , 'tb_usuario.name as no_profissional'
            , 'nu_quantidade'
            , 'tb_comanda_servico.vl_venda'
            , 'tb_comanda_servico.vl_venda_cartao'
            , 'tb_servico.nu_desconto_promocional'
            , DB::raw('(nu_quantidade * tb_comanda_servico.vl_venda) * (100 - tb_servico.nu_comissao_percentual)/100 as vl_total')
            , 'tb_cliente.no_cliente'
            , 'tb_comanda.updated_at'
        )
            ->join('tb_comanda', 'tb_comanda.id_comanda', '=', 'tb_comanda_servico.id_comanda')
            ->join('tb_cliente', 'tb_cliente.id_cliente', '=', 'tb_comanda.id_cliente')
            ->join('tb_servico', 'tb_servico.id_servico', '=', 'tb_comanda_servico.id_servico')
            ->join('tb_profissional', 'tb_profissional.id_profissional', '=', 'tb_comanda_servico.id_profissional')
            ->join('tb_usuario', 'tb_profissional.id_usuario', '=', 'tb_usuario.id')
            ->where('tb_comanda_servico.id_comanda', $comanda->id_comanda)
            ->orderBy('tb_comanda_servico.created_at', 'DESC');
    }

    /**
     * @param ComandaEntity $comanda
     * @return Builder
     */
    public function listarComandaProduto(ComandaEntity $comanda)
    {
        return ComandaProdutoEntity::select('id_comanda_produto', 'no_produto', 'nu_quantidade', 'tb_comanda_produto.vl_venda',
            'tb_comanda_produto.vl_venda_cartao', 'tb_produto.nu_desconto_promocional')
            ->join('tb_produto', 'tb_produto.id_produto', '=', 'tb_comanda_produto.id_produto')
            ->where('tb_comanda_produto.id_comanda', $comanda->id_comanda)
            ->orderBy('tb_comanda_produto.created_at', 'DESC');
    }

    /**
     * @param ComandaEntity $comanda
     * @return Builder
     */
    public function listarComandaPagamento(ComandaEntity $comanda)
    {
        return ComandaPagamentoEntity::select('id_comanda_pagamento', 'tb_comanda_pagamento.id_tipo_pagamento', 'no_tipo_pagamento', 'vl_pagamento')
            ->join('tb_tipo_pagamento', 'tb_tipo_pagamento.id_tipo_pagamento', '=', 'tb_comanda_pagamento.id_tipo_pagamento')
            ->where('tb_comanda_pagamento.id_comanda', $comanda->id_comanda)
            ->orderBy('tb_comanda_pagamento.created_at', 'DESC');
    }
}
