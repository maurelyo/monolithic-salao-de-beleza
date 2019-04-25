<?php


namespace App\Domain;


use App\Traits\UsuarioLogado as UsuarioLogadoTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class ProfissionalRepository
 * @package Domain
 */
class ProfissionalRepository
{
    use UsuarioLogadoTrait;

    /**
     * Lista os profissionais com acesso ao sistema
     * e perfil de Usuario comum
     *
     * @param bool $booUsuarioComum
     * @return \Illuminate\Database\Query\Builder
     */
    public function listarProfissionais($booUsuarioComum = false)
    {
        $queryBuilder = DB::table('tb_profissional as pro')
            ->select(
                'pro.id_profissional'
                , 'pro.co_cnpj'
                , 'pro.dt_nascimento'
                , 'pro.nu_telefone'
                , 'pro.tx_foto'
                , 'pro.in_ativo'
                , 'pro.created_at'
                , 'pro.updated_at'
                , 'pro.id_usuario'
                , 'users.name as no_profissional'
                , 'users.email as no_email'
            )
            ->join('users', 'users.id', '=', 'pro.id_usuario')
            ->leftJoin('model_has_roles as mhr', 'mhr.model_id', '=', 'users.id')
            ->join('roles as rol', 'rol.id', '=', 'mhr.role_id')
            ->where('pro.in_ativo', true)
            ->orderBy('users.name');
        if ($booUsuarioComum) {
            $queryBuilder->where('rol.id', PerfilEntity::ID_PERFIL_USUARIO_COMUM);
        }

        if (!Auth::user()->hasRole(PerfilEntity::NO_PERFIL_ADMIN)) {
            $queryBuilder->where('pro.id_profissional', $this->getIdProfissionalLogado());
        }
        return $queryBuilder;
    }
}
