<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ManterClienteUsuarioComumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Cliente
        Permission::findByName('cadastrar cliente');
        Permission::findByName('editar cliente');
        Permission::findByName('excluir cliente');

        // Busca perfil do usuário comum (funcionárias)
        $role = Role::findByName('Usuário comum');
        $role->givePermissionTo(['cadastrar cliente', 'editar cliente', 'excluir cliente']);
    }
}
