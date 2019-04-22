<?php

namespace App\Domain;

use Illuminate\Database\Eloquent\Model;

class PerfilEntity extends Model
{
    const ID_PERFIL_ADMIN = 4;
    const ID_PERFIL_SECRETARIA = 6;
    const ID_PERFIL_USUARIO_COMUM = 5;

    /**
     * @var string
     */
    protected $table = 'roles';
}
