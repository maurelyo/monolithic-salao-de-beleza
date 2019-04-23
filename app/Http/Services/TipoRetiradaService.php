<?php

namespace App\Http\Services;

use App\Domain\TipoRetiradaEntity;

/**
 * Class TipoRetiradaService
 * @package App\Http\Services
 */
class TipoRetiradaService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return TipoRetiradaEntity::where('in_ativo', true);
    }
}
