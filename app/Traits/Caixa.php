<?php

namespace App\Traits;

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
     * @return bool
     */
    public static function isCaixaAberto()
    {
        $caixaAberto = \App\Caixa::where('in_ativo', true)->whereNull('dt_fechamento')->first();
        return $caixaAberto instanceof \App\Caixa;
    }

    /**
     * @return null
     */
    public static function getIdCaixaAberto()
    {
        $caixaAberto = \App\Caixa::where('in_ativo', true)->whereNull('dt_fechamento')->first();
        return $caixaAberto->id_caixa ?? null;
    }
}