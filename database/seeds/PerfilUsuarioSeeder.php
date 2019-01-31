<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PerfilUsuarioSeeder extends Seeder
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
        Permission::create(['name' => 'listar cliente']);
        Permission::create(['name' => 'cadastrar cliente']);
        Permission::create(['name' => 'editar cliente']);
        Permission::create(['name' => 'excluir cliente']);

        // Profissional
        Permission::create(['name' => 'listar profissional']);
        Permission::create(['name' => 'cadastrar profissional']);
        Permission::create(['name' => 'editar profissional']);
        Permission::create(['name' => 'excluir profissional']);

        // Produto
        Permission::create(['name' => 'listar produto']);
        Permission::create(['name' => 'cadastrar produto']);
        Permission::create(['name' => 'editar produto']);
        Permission::create(['name' => 'excluir produto']);

        // Servico
        Permission::create(['name' => 'listar servico']);
        Permission::create(['name' => 'cadastrar servico']);
        Permission::create(['name' => 'editar servico']);
        Permission::create(['name' => 'excluir servico']);

        // Comanda
        Permission::create(['name' => 'listar comanda']);
        Permission::create(['name' => 'cadastrar comanda']);
        Permission::create(['name' => 'editar comanda']);
        Permission::create(['name' => 'exibir comanda']);

        // Caixa
        Permission::create(['name' => 'listar caixa']);
        Permission::create(['name' => 'cadastrar caixa']);
        Permission::create(['name' => 'editar caixa']);
        Permission::create(['name' => 'exibir caixa']);

        // Retirada
        Permission::create(['name' => 'listar retirada']);
        Permission::create(['name' => 'cadastrar retirada']);
        Permission::create(['name' => 'editar retirada']);
        Permission::create(['name' => 'excluir retirada']);

        // Criação do usuário admin
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo(Permission::all());

        // Criação do usuário super admin
        $role = Role::create(['name' => 'super-admin']);
        $role->givePermissionTo(Permission::all());

        // Criação do usuário comum (funcionárias)
        $role = Role::create(['name' => 'usuario']);
        $role->givePermissionTo(['listar cliente', 'listar profissional', 'listar produto', 'listar servico',
            'listar comanda', 'listar retirada']);
    }
}
