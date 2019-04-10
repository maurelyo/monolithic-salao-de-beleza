<?php

namespace App\Traits;

use App\Caixa as CaixaEntity;
use DateTime;

/**
 * Trait Caixa
 * @package App\Traits
 */
trait Caixa
{
    /**
     * Boot function from laravel.
     */
    protected static function boot()
    {
        parent::boot();
    }

    /**
     * Verifica se existe algum caixa sem data de fechamento
     * @return bool
     */
    public static function isCaixaAberto(): bool
    {
        $caixaAberto = \App\Caixa::where('in_ativo', true)->whereNull('dt_fechamento')->first();
        return $caixaAberto instanceof \App\Caixa;
    }

    /**
     * Retorna o UUID do caixa aberto ou nulo
     * @return null
     */
    public static function getIdCaixaAberto()
    {
        $caixaAberto = \App\Caixa::where('in_ativo', true)->whereNull('dt_fechamento')->first();
        return $caixaAberto->id_caixa ?? null;
    }

    /**
     * Verifica se o caixa aberto tem data de criação igual ao dia de hoje
     * @return bool
     */
    public static function isCaixaDeHoje(): bool
    {
        if (self::isCaixaAberto() && is_string($idCaixa = self::getIdCaixaAberto())) {
            return CaixaEntity::find($idCaixa)->created_at->format('Ymd') === now()->format('Ymd');
        } else {
            return false;
        }
    }

    /**
     * @return DateTime
     */
    public static function getDataInicioFaturamento(): \DateTime
    {
        return self::calcularPeriodoFaturamento()['dtInicial'];
    }

    /**
     * @return DateTime
     */
    public static function getDataFechamentoFaturamento(): \DateTime
    {
        return self::calcularPeriodoFaturamento()['dtFinal'];
    }

    /**
     * @return array
     */
    private static function calcularPeriodoFaturamento():array
    {
        $diaDePagamento = 10;

        $ultimoMesAno = 12;
        $diaAtual = (int) date('d');
        $mesAtual = $mesFinal = (int) date('m');
        $anoAtual = $anoFinal = (int) date('Y');

        if ($diaAtual >= $diaDePagamento) {
            ++$mesFinal;
            if ($mesAtual > $ultimoMesAno) {
                $mesAtual = 01;
                ++$anoFinal;
            }
        } else {
            --$mesAtual;
            if ($mesAtual == 0) {
                $mesAtual = $ultimoMesAno;
                --$anoAtual;
            }
        }
        $mesAtual = $mesAtual < 10 ? '0' . $mesAtual : $mesAtual;
        $mesFinal = $mesFinal < 10 ? '0' . $mesFinal : $mesFinal;
        $dtInicial = (string) $anoAtual . $mesAtual . $diaDePagamento;
        $dtFinal = (string) $anoFinal . $mesFinal . --$diaDePagamento;
        return [
            'dtInicial' => DateTime::createFromFormat('Ymd', $dtInicial),
            'dtFinal' => DateTime::createFromFormat('Ymd', $dtFinal),
        ];
    }
}
