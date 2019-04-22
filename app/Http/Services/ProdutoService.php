<?php

namespace App\Http\Services;

use App\Domain\ProdutoEntity;

/**
 * Class ProdutoService
 * @package App\Http\Services
 */
class ProdutoService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return ProdutoEntity::where('in_ativo', true)->orderBy('no_produto');
    }
}
