<?php

namespace App\Traits;

use App\Caixa as CaixaEntity;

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
}
