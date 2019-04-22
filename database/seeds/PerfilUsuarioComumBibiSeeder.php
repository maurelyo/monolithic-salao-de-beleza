<?php

use App\Domain\UsuarioEntity;
use Illuminate\Database\Seeder;

class PerfilUsuarioComumBibiSeeder extends Seeder
{
    const ID_USUARIO_ADMIN = 8;
    const NO_PERFIL_USUARIO_COMUM = 'Usuário comum';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $usuario = UsuarioEntity::find(self::ID_USUARIO_ADMIN);
        $usuario->assignRole(self::NO_PERFIL_USUARIO_COMUM);
    }
}
