<?php

use App\Domain\PerfilEntity;
use App\Domain\UsuarioEntity;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class PerfilUsuarioComumBibiSeeder extends Seeder
{
    const ID_USUARIO_ADMIN = 8;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $usuario = UsuarioEntity::find(self::ID_USUARIO_ADMIN);
        $role = Role::findByName(PerfilEntity::NO_PERFIL_USUARIO_COMUM);
        $usuario->assignRole($role);
    }
}
