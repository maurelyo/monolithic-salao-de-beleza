<?php

namespace App\Domain;

use Illuminate\Database\Eloquent\Model;

class PerfilEntity extends Model
{
    const ID_PERFIL_ADMIN = 4;
    const ID_PERFIL_USUARIO_COMUM = 5;
    const ID_PERFIL_SECRETARIA = 6;

    const NO_PERFIL_ADMIN = 'Administrador';
    const NO_PERFIL_USUARIO_COMUM = 'Usuário comum';
    const NO_PERFIL_SECRETARIA = 'Recepcionista secretária';

    /**
     * @var string
     */
    protected $table = 'tb_perfil';
}
