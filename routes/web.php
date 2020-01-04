<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    if (!Auth::user()) {
        return view('welcome');
    }
    if (Auth::user()->hasRole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN)) {
        return redirect()->route('caixa.create');
    }
    return redirect()->route('profissional.show', [\App\Traits\UsuarioLogado::getIdProfissionalLogado()]);
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/pesquisa/{query}', 'PesquisaController@index')->where('query', '.*');

// Profissional Resource
Route::get('/profissional', 'ProfissionalController@index')->name('profissional.index');

// Servico Resource
Route::get('/servico', 'ServicoController@index')->name('servico.index');

// Produto Resource
Route::get('/produto', 'ProdutoController@index')->name('produto.index');

// Retirada Resource
Route::get('/retirada', 'RetiradaController@index')->name('retirada.index');

Route::get('/profissional/{profissional}/dashboard', 'ProfissionalController@show')->name('profissional.show');

// Folha de pagamento
Route::get('/folha-pagamento', 'FolhaPagamentoController@index')->name('folha-pagamento.index');
Route::put('/folha-pagamento', 'FolhaPagamentoController@update')->name('folha-pagamento.update');
Route::get('/folha-pagamento/{profissional}/{dt_inicial}/{dt_final}', 'FolhaPagamentoController@show')->name('folha-pagamento.show');

// Evento Resource - Somente listar
Route::get('/eventos', 'EventoController@index')->name('evento.index');

// Agenda Resource
Route::get('/agenda/{dtAgenda?}', 'AgendaController@index')->name('agenda.index')
    ->where('dtAgenda', '\d{4}(\-)(((0)[0-9])|((1)[0-2]))(\-)([0-2][0-9]|(3)[0-1])$');


Route::group(['middleware' => ['role:' . \App\Domain\PerfilEntity::NO_PERFIL_ADMIN]], function() {
    // Relatorio
    Route::get('/relatorio', 'RelatorioController@index')->name('relatorio');

    // Cliente
    Route::get('/cliente', 'ClienteController@index')->name('cliente.index');
    Route::get('/cliente/cadastrar', 'ClienteController@create')->name('cliente.create');
    Route::post('/cliente/cadastrar', 'ClienteController@store')->name('cliente.store');
    Route::get('/cliente/{cliente}/deletar', 'ClienteController@destroy')->name('cliente.destroy');
    Route::get('/cliente/{cliente}/editar', 'ClienteController@edit')->name('cliente.edit');
    Route::put('/cliente/{cliente}', 'ClienteController@update')->name('cliente.update');
    Route::get('/cliente/{cliente}/dashboard', 'ClienteController@show')->name('cliente.show');

    // Profissional
    Route::get('/profissional/cadastrar', 'ProfissionalController@create')->name('profissional.create');
    Route::post('/profissional/cadastrar', 'ProfissionalController@store')->name('profissional.store');
    Route::get('/profissional/{profissional}/deletar', 'ProfissionalController@destroy')->name('profissional.destroy');
    Route::get('/profissional/{profissional}/editar', 'ProfissionalController@edit')->name('profissional.edit');
    Route::put('/profissional/{profissional}', 'ProfissionalController@update')->name('profissional.update');

    // Produto
    Route::get('/produto/cadastrar', 'ProdutoController@create')->name('produto.create');
    Route::post('/produto/cadastrar', 'ProdutoController@store')->name('produto.store');
    Route::get('/produto/{produto}/editar', 'ProdutoController@edit')->name('produto.edit');
    Route::put('/produto/{produto}', 'ProdutoController@update')->name('produto.update');
    Route::get('/produto/{produto}/deletar', 'ProdutoController@destroy')->name('produto.destroy');

    // Serviço
    Route::get('/servico/cadastrar', 'ServicoController@create')->name('servico.create');
    Route::post('/servico/cadastrar', 'ServicoController@store')->name('servico.store');
    Route::get('/servico/{servico}/editar', 'ServicoController@edit')->name('servico.edit');
    Route::put('/servico/{servico}', 'ServicoController@update')->name('servico.update');
    Route::get('/servico/{servico}/deletar', 'ServicoController@destroy')->name('servico.destroy');

    // Caixa
    Route::get('/caixa', 'CaixaController@index')->name('caixa.index');
    Route::get('/caixa/cadastrar', 'CaixaController@create')->name('caixa.create');
    Route::post('/caixa/cadastrar', 'CaixaController@store')->name('caixa.store');
    Route::get('/caixa/{caixa}', 'CaixaController@show')->name('caixa.show');
    Route::put('/caixa/{caixa}', 'CaixaController@update')->name('caixa.update');

    // Comanda
    Route::get('/comanda', 'ComandaController@index')->name('comanda.index');
    Route::get('/comanda/{comanda}/detalhar', 'ComandaController@show')->name('comanda.show');
    Route::get('/comanda/cadastrar', 'ComandaController@create')->name('comanda.create');
    Route::post('/comanda/cadastrar', 'ComandaController@store')->name('comanda.store');
    Route::get('/comanda/{comanda}/editar', 'ComandaController@edit')->name('comanda.edit');
    Route::put('/comanda/{comanda}', 'ComandaController@update')->name('comanda.update');
    Route::post('/comanda/{comanda}/servico', 'ComandaServicoController@store')->name('comanda_servico.store');
    Route::get('/comanda/{comanda}/servico/{comandaServico}/deletar', 'ComandaServicoController@destroy')->name('comanda_servico.destroy');
    Route::post('/comanda/{comanda}/produto', 'ComandaProdutoController@store')->name('comanda_produto.store');
    Route::get('/comanda/{comanda}/produto/{comandaProduto}/deletar', 'ComandaProdutoController@destroy')->name('comanda_produto.destroy');
    Route::post('/comanda/{comanda}/pagamento', 'ComandaPagamentoController@store')->name('comanda_pagamento.store');
    Route::get('/comanda/{comanda}/pagamento/{comandaPagamento}/deletar', 'ComandaPagamentoController@destroy')->name('comanda_pagamento.destroy');
    Route::get('/comanda-servico/{comanda}', 'ComandaServicoController@show')->name('comanda_servico.show');

    // Retirada
    Route::get('/retirada/cadastrar', 'RetiradaController@create')->name('retirada.create');
    Route::post('/retirada/cadastrar', 'RetiradaController@store')->name('retirada.store');
    Route::get('/retirada/{retirada}/editar', 'RetiradaController@edit')->name('retirada.edit');
    Route::put('/retirada/{retirada}', 'RetiradaController@update')->name('retirada.update');
    Route::get('/retirada/{retirada}/deletar', 'RetiradaController@destroy')->name('retirada.destroy');

    // Encaixe Resource
    Route::get('/encaixe/cadastrar', 'EncaixeController@create')->name('encaixe.create');
    Route::post('/encaixe/cadastrar', 'EncaixeController@store')->name('encaixe.store');
    Route::get('/encaixe/{encaixe}/deletar', 'EncaixeController@destroy')->name('encaixe.destroy');
    Route::get('/encaixe/{encaixe}/editar', 'EncaixeController@edit')->name('encaixe.edit');
    Route::put('/encaixe/{encaixe}', 'EncaixeController@update')->name('encaixe.update');

    // Evento Resource
    Route::get('/evento/cadastrar/{dtAgenda}', 'EventoController@create')->name('evento.create')
        ->where('dtAgenda', '\d{4}(\-)(((0)[0-9])|((1)[0-2]))(\-)([0-2][0-9]|(3)[0-1])$');
    Route::post('/evento/cadastrar', 'EventoController@store')->name('evento.store');
    Route::get('/evento/{evento}', 'EventoController@destroy')->name('evento.destroy');
    Route::get('/evento/{evento}/editar', 'EventoController@edit')->name('evento.edit');
    Route::put('/evento/{evento}', 'EventoController@update')->name('evento.update');
});
