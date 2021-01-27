<?php

use Illuminate\Database\Seeder;
use App\Domain\PerfilEntity;
use App\Domain\PermissionEntity;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class PerfilSeeder extends Seeder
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

        // Excluir não existentes
        DB::table('role_has_permissions')->whereIn('permission_id', [35, 53]);
        PermissionEntity::destroy([35, 53]);

        $arrUpdate = [
            29 => ['guard_name' => 'web', 'name' => 'ClienteController@index', 'route' => '/cliente', 'alias' => 'cliente.index', 'verb' => 'get'],//listar cliente
            30 => ['guard_name' => 'web', 'name' => 'ClienteController@store', 'route' => '/cliente/cadastrar', 'alias' => 'cliente.store', 'verb' => 'post'],//cadastrar cliente
            31 => ['guard_name' => 'web', 'name' => 'ClienteController@update', 'route' => '/cliente/{cliente}', 'alias' => 'cliente.update', 'verb' => 'put'],//editar cliente
            32 => ['guard_name' => 'web', 'name' => 'ClienteController@destroy', 'route' => '/cliente/{cliente}/deletar', 'alias' => 'cliente.destroy', 'verb' => 'get'],//excluir cliente
            33 => ['guard_name' => 'web', 'name' => 'ProfissionalController@index', 'route' => '/profissional', 'alias' => 'profissional.index', 'verb' => 'get'],//listar profissional
            34 => ['guard_name' => 'web', 'name' => 'ProfissionalController@store', 'route' => '/profissional/cadastrar', 'alias' => 'profissional.store', 'verb' => 'post'],//cadastrar profissional
            // 35 => 'ProfissionalController@update',//editar profissional
            36 => ['guard_name' => 'web', 'name' => 'ProfissionalController@destroy', 'route' => '/profissional/{profissional}/deletar', 'alias' => 'profissional.destroy', 'verb' => 'get'],//excluir profissional
            37 => ['guard_name' => 'web', 'name' => 'ProdutoController@index', 'route' => '/produto', 'alias' => 'produto.index', 'verb' => 'get'],//listar produto
            38 => ['guard_name' => 'web', 'name' => 'ProdutoController@store', 'route' => '/produto/cadastrar', 'alias' => 'produto.store', 'verb' => 'post'],//cadastrar produto
            39 => ['guard_name' => 'web', 'name' => 'ProdutoController@update', 'route' => '/produto/{produto}', 'alias' => 'produto.update', 'verb' => 'put'],//editar produto
            40 => ['guard_name' => 'web', 'name' => 'ProdutoController@destroy', 'route' => '/produto/{produto}/deletar', 'alias' => 'produto.destroy', 'verb' => 'get'],//excluir produto
            41 => ['guard_name' => 'web', 'name' => 'ServicoController@index', 'route' => '/servico', 'alias' => 'servico.index', 'verb' => 'get'],//listar servico
            42 => ['guard_name' => 'web', 'name' => 'ServicoController@store', 'route' => '/servico/cadastrar', 'alias' => 'servico.store', 'verb' => 'post'],//cadastrar servico
            43 => ['guard_name' => 'web', 'name' => 'ServicoController@update', 'route' => '/servico/{servico}', 'alias' => 'servico.update', 'verb' => 'put'],//editar servico
            44 => ['guard_name' => 'web', 'name' => 'ServicoController@destroy', 'route' => '/servico/{servico}/deletar', 'alias' => 'servico.destroy', 'verb' => 'get'],//excluir servico
            45 => ['guard_name' => 'web', 'name' => 'ComandaController@index', 'route' => '/comanda', 'alias' => 'comanda.index', 'verb' => 'get'],//listar comanda
            46 => ['guard_name' => 'web', 'name' => 'ComandaController@store', 'route' => '/comanda/cadastrar', 'alias' => 'comanda.store', 'verb' => 'post'],//cadastrar comanda
            47 => ['guard_name' => 'web', 'name' => 'ComandaController@update', 'route' => '/comanda/{comanda}', 'alias' => 'comanda.update', 'verb' => 'put'],//editar comanda
            48 => ['guard_name' => 'web', 'name' => 'ComandaController@show', 'route' => '/comanda/{comanda}/detalhar', 'alias' => 'comanda.show', 'verb' => 'get'],//exibir comanda
            49 => ['guard_name' => 'web', 'name' => 'CaixaController@index', 'route' => '/caixa', 'alias' => 'caixa.index', 'verb' => 'get'],//listar caixa
            50 => ['guard_name' => 'web', 'name' => 'CaixaController@store', 'route' => '/caixa/cadastrar', 'alias' => 'caixa.store', 'verb' => 'post'],//cadastrar caixa
            51 => ['guard_name' => 'web', 'name' => 'CaixaController@update', 'route' => '/caixa/{caixa}', 'alias' => 'caixa.update', 'verb' => 'put'],//editar caixa
            52 => ['guard_name' => 'web', 'name' => 'CaixaController@show', 'route' => '/caixa/{caixa}', 'alias' => 'caixa.show', 'verb' => 'get'],//exibir caixa
            // 53 => 'RetiradaController@index',//listar retirada
            54 => ['guard_name' => 'web', 'name' => 'RetiradaController@store', 'route' => '/retirada/cadastrar', 'alias' => 'retirada.store', 'verb' => 'post'],//cadastrar retirada
            55 => ['guard_name' => 'web', 'name' => 'RetiradaController@update', 'route' => '/retirada/{retirada}', 'alias' => 'retirada.update', 'verb' => 'put'],//editar retirada
            56 => ['guard_name' => 'web', 'name' => 'RetiradaController@destroy', 'route' => '/retirada/{retirada}/deletar', 'alias' => 'retirada.destroy', 'verb' => 'get'],//excluir retirada
        ];
        
        // Atualizar existentes
        foreach ($arrUpdate as $key => $value) {
            $role = PermissionEntity::find($key);
            $role->name = $value['name'];
            $role->route = $value['route'];
            $role->alias = $value['alias'];
            $role->verb = $value['verb'];
            $role->save();
        }

        // Caixa
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'CaixaController@create', 'route' => '/caixa/cadastrar', 'alias' => 'caixa.create', 'verb' => 'get']);

        // Cliente
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ClienteController@create', 'route' => '/cliente/cadastrar', 'alias' => 'cliente.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ClienteController@edit', 'route' => '/cliente/{cliente}/editar', 'alias' => 'cliente.edit', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ClienteController@show', 'route' => '/cliente/{cliente}/dashboard', 'alias' => 'cliente.show', 'verb' => 'get']);

        // Profissional
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ProfissionalController@show', 'route' => '/profissional/{profissional}/dashboard', 'alias' => 'profissional.show', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ProfissionalController@create', 'route' => '/profissional/cadastrar', 'alias' => 'profissional.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ProfissionalController@edit', 'route' => '/profissional/{profissional}/editar', 'alias' => 'profissional.edit', 'verb' => 'get']);

        // Produto
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ProdutoController@create', 'route' => '/produto/cadastrar', 'alias' => 'produto.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ProdutoController@edit', 'route' => '/produto/{produto}/editar', 'alias' => 'produto.edit', 'verb' => 'get']);

        // Servico
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ServicoController@create', 'route' => '/servico/cadastrar', 'alias' => 'servico.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ServicoController@edit', 'route' => '/servico/{servico}/editar', 'alias' => 'servico.edit', 'verb' => 'get']);

        // Agenda
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'AgendaController@index', 'route' => '/agenda/{dtAgenda?}', 'alias' => 'agenda.index', 'verb' => 'get']);

        // Comanda
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaController@create', 'route' => '/comanda/cadastrar', 'alias' => 'comanda.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaController@edit', 'route' => '/comanda/{comanda}/editar', 'alias' => 'comanda.edit', 'verb' => 'get']);

        // Comanda Pagamento
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaPagamentoController@store', 'route' => '/comanda/{comanda}/pagamento', 'alias' => 'comanda_pagamento.store', 'verb' => 'post']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaPagamentoController@destroy', 'route' => '/comanda/{comanda}/pagamento/{comandaPagamento}/deletar', 'alias' => 'comanda_pagamento.destroy', 'verb' => 'get']);

        // Comanda Produto
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaProdutoController@store', 'route' => '/comanda/{comanda}/produto', 'alias' => 'comanda_produto.store', 'verb' => 'post']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaProdutoController@destroy', 'route' => '/comanda/{comanda}/produto/{comandaProduto}/deletar', 'alias' => 'comanda_produto.destroy', 'verb' => 'get']);

        // Comanda Servico
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaServicoController@store', 'route' => '/comanda/{comanda}/servico', 'alias' => 'comanda_servico.store', 'verb' => 'post']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaServicoController@destroy', 'route' => '/comanda/{comanda}/servico/{comandaServico}/deletar', 'alias' => 'comanda_servico.destroy', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'ComandaServicoController@show', 'route' => '/comanda-servico/{comanda}', 'alias' => 'comanda_servico.show', 'verb' => 'get']);

        // Encaixe
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EncaixeController@create', 'route' => '/encaixe/cadastrar', 'alias' => 'encaixe.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EncaixeController@store', 'route' => '/encaixe/cadastrar', 'alias' => 'encaixe.store', 'verb' => 'post']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EncaixeController@index', 'route' => '/encaixe', 'alias' => 'encaixe.index', 'verb' => 'get']);

        // Evento
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EventoController@create', 'route' => '/evento/cadastrar/{dtAgenda}', 'alias' => 'evento.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EventoController@index', 'route' => '/eventos', 'alias' => 'evento.index', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EventoController@store', 'route' => '/evento/cadastrar', 'alias' => 'evento.store', 'verb' => 'post']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EventoController@update', 'route' => '/evento/{evento}', 'alias' => 'evento.update', 'verb' => 'put']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EventoController@destroy', 'route' => '/evento/{evento}', 'alias' => 'evento.destroy', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'EventoController@edit', 'route' => '/evento/{evento}/editar', 'alias' => 'evento.edit', 'verb' => 'get']);

        // Folha Pagamento
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'FolhaPagamentoController@index', 'route' => '/folha-pagamento', 'alias' => 'folha-pagamento.index', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'FolhaPagamentoController@update', 'route' => '/folha-pagamento', 'alias' => 'folha-pagamento.update', 'verb' => 'put']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'FolhaPagamentoController@show', 'route' => '/folha-pagamento/{profissional}/{dt_inicial}/{dt_final}', 'alias' => 'folha-pagamento.show', 'verb' => 'get']);

        // Retirada
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'RetiradaController@create', 'route' => '/retirada/cadastrar', 'alias' => 'retirada.create', 'verb' => 'get']);
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'RetiradaController@edit', 'route' => '/retirada/{retirada}/editar', 'alias' => 'retirada.edit', 'verb' => 'get']);

        // Home
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'HomeController@index', 'route' => '/home', 'alias' => 'home', 'verb' => 'get']);

        // Pesquisa
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'PesquisaController@index', 'route' => '/pesquisa/{query}', 'alias' => 'pesquisa', 'verb' => 'get']);

        // Relatorio
        PermissionEntity::create(['guard_name' => 'web', 'name' => 'RelatorioController@index', 'route' => '/relatorio', 'alias' => 'relatorio', 'verb' => 'get']);

        // Atualizar permissoes perfil admin
        $role = Role::findByName(PerfilEntity::NO_PERFIL_ADMIN, 'web');
        $permissions = PermissionEntity::all();
        $arrPermissions = [];
        foreach ($permissions as $key => $value) {
            $arrPermissions[] = $value['name'];
        }
        $role->syncPermissions($arrPermissions);

        // Atualizar permissoes perfil usuario comum
        $role = Role::findByName(PerfilEntity::NO_PERFIL_USUARIO_COMUM, 'web');
        $role->syncPermissions([
            'HomeController@index',
            'PesquisaController@index',
            'ProfissionalController@index',
            'ServicoController@index',
            'ProdutoController@index',
            'ProfissionalController@show',
            'AgendaController@index',
            // 'ClienteController@index',  
            // 'ClienteController@show',  
            // 'ComandaController@index',
            'EventoController@index', 
            'FolhaPagamentoController@index',
            'FolhaPagamentoController@show',
            'FolhaPagamentoController@update',
        ]);

        // Atualizar permissoes perfil recepcionista
        $role = Role::findByName(PerfilEntity::NO_PERFIL_SECRETARIA, 'web');
        $role->syncPermissions([
            'ClienteController@index',//listar cliente
            'ClienteController@store',//cadastrar cliente
            'ClienteController@update',//editar cliente
            'ClienteController@destroy',//excluir cliente
            'ProfissionalController@index',//listar profissional
            // 'ProfissionalController@store',//cadastrar profissional
            // 'ProfissionalController@destroy',//excluir profissional
            'ProdutoController@index',//listar produto
            'ProdutoController@store',//cadastrar produto
            'ProdutoController@update',//editar produto
            'ProdutoController@destroy',//excluir produto
            'ServicoController@index',//listar servico
            // 'ServicoController@store',//cadastrar servico
            // 'ServicoController@update',//editar servico
            // 'ServicoController@destroy',//excluir servico
            'ComandaController@index',//listar comanda
            'ComandaController@edit',//listar comanda
            'ComandaController@store',//cadastrar comanda
            'ComandaController@update',//editar comanda
            'ComandaController@show',//exibir comanda
            'CaixaController@store',//cadastrar caixa
            'CaixaController@show',//exibir caixa
            'AgendaController@index',
            'ComandaPagamentoController@store',
            'ComandaPagamentoController@destroy',
            'ComandaProdutoController@store',
            'ComandaProdutoController@destroy',
            'ComandaServicoController@store',
            'ComandaServicoController@destroy',
            'ComandaServicoController@show',
            'EncaixeController@create',
            'EncaixeController@store',
            'EncaixeController@index',
            'EventoController@create',
            'EventoController@index',
            'EventoController@store',
            'EventoController@edit',
            'EventoController@update',
            'EventoController@destroy',
            'HomeController@index',
            'PesquisaController@index',
            'ProfissionalController@show',
            'ClienteController@create',
            'ClienteController@show',
            // 'ProfissionalController@create',
            // 'ProfissionalController@edit',
            'CaixaController@create',
            'ComandaController@create',
            // 'ProdutoController@create',
            // 'ProdutoController@edit',
            // 'ServicoController@create',
            // 'CaixaController@index',//listar caixa
            // 'CaixaController@update',//editar caixa
            // 'RetiradaController@store',//cadastrar retirada
            // 'RetiradaController@update',//editar retirada
            // 'RetiradaController@destroy',//excluir retirada
            // 'FolhaPagamentoController@index',
            // 'FolhaPagamentoController@update',
            // 'FolhaPagamentoController@show',
            // 'RelatorioController@index',
        ]);
    }
}
