<?php


namespace App\Domain;


use App\Traits\UsuarioLogado as UsuarioLogadoTrait;

/**
 * Class ClienteRepository
 * @package Domain
 */
class ClienteRepository
{
    use UsuarioLogadoTrait;

    /**
     * @param $mixTextoPesquisa
     * @return mixed
     */
    public function pesquisar($mixTextoPesquisa)
    {
        return ClienteEntity::where('in_ativo', true)
            ->whereRaw('unaccent(no_cliente) ilike unaccent(\'%' . $mixTextoPesquisa . '%\')')
            ->orWhere('nu_telefone', 'ilike', '%' . $mixTextoPesquisa . '%')
            ->orWhere('no_email', 'ilike', '%' . $mixTextoPesquisa . '%')
            ->orWhere('dt_nascimento', 'ilike', '%' . $mixTextoPesquisa . '%')
            ->take(3);            
    }
}
