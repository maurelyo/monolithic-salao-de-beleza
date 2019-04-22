<?php

use App\Domain\UsuarioEntity;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PerfilSecretariaSeeder extends Seeder
{
    const ID_USUARIO_SECRETEARIA = 9;
    const NO_PERFIL_SECRETEARIA = 'Recepcionista secretária';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Criação do usuário Recepcionista secretária
        $role = Role::create(['name' => self::NO_PERFIL_SECRETEARIA]);
        $role->givePermissionTo(Permission::all());
        $usuario = UsuarioEntity::find(self::ID_USUARIO_SECRETEARIA);
        $usuario->assignRole(self::NO_PERFIL_SECRETEARIA);
    }
}
