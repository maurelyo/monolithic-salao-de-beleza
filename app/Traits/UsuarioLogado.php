<?php

namespace App\Traits;

use App\Domain\ProfissionalEntity;
use Illuminate\Support\Facades\Auth;

/**
 * Trait Usuario
 * @package App\Traits
 */
trait UsuarioLogado
{
    /**
     * Boot function from laravel.
     */
    protected static function boot()
    {
        parent::boot();
    }

    /**
     * Retorna o UUID do profissional logado ou nulo
     * @return null
     */
    public static function getIdProfissionalLogado()
    {
        $idUsuarioLogado = Auth::user()->getAuthIdentifier();
        $objRetorno = ProfissionalEntity::where('in_ativo', true)->where('id_usuario', $idUsuarioLogado)->first();
        return $objRetorno->id_profissional ?? null;
    }
}
