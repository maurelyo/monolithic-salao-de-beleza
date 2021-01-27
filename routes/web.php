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

use App\Domain\PerfilEntity;
use App\Domain\PermissionRepository;
use App\Traits\UsuarioLogado;

Route::get('/', function () {
    if (!Auth::user()) {
        return view('welcome');
    }
    if (Auth::user()->hasRole(PerfilEntity::NO_PERFIL_ADMIN)) {
        return redirect()->route('caixa.create');
    }
    if (UsuarioLogado::getIdProfissionalLogado() 
        && Auth::user()->hasRole(PerfilEntity::NO_PERFIL_USUARIO_COMUM) 
    ) {
        return redirect()->route('profissional.show', [UsuarioLogado::getIdProfissionalLogado()]);
    }
    return redirect()->route('home');
});

Auth::routes();

function getByName($strName) {
    $routes = Route::getRoutes();
    foreach ($routes as $route) {
        if ($route->getName() === $strName) {
            return $route;
        }
    }
}

$permissions = PermissionRepository::getRolePermissions(PerfilEntity::NO_PERFIL_ADMIN);
foreach ($permissions as $value) {
    $method = $value->verb;
    Route::$method($value->route, $value->name)->name($value->alias)->middleware(['role' =>  'role:' . PerfilEntity::NO_PERFIL_ADMIN]);
};

$permissions = PermissionRepository::getRolePermissions(PerfilEntity::NO_PERFIL_SECRETARIA);
foreach ($permissions as $value) {
    $route = getByName($value->alias);
    if ($route) {
        $route->middleware(['role' => $route->middleware()['role'] . '|' . PerfilEntity::NO_PERFIL_SECRETARIA]);
    }
}

$permissions = PermissionRepository::getRolePermissions(PerfilEntity::NO_PERFIL_USUARIO_COMUM);
foreach ($permissions as $value) {
    $route = getByName($value->alias);
    if ($route) {
        $route->middleware(['role' => $route->middleware()['role'] . '|' . PerfilEntity::NO_PERFIL_USUARIO_COMUM]);
    }
}

Route::get('/pesquisa/{query}', 'PesquisaController@index')
    ->where('query', '.*');

Route::get('/agenda/{dtAgenda?}', 'AgendaController@index')->name('agenda.index')
     ->where('dtAgenda', '\d{4}(\-)(((0)[0-9])|((1)[0-2]))(\-)([0-2][0-9]|(3)[0-1])$');

Route::get('/evento/cadastrar/{dtAgenda}', 'EventoController@create')->name('evento.create')
    ->where('dtAgenda', '\d{4}(\-)(((0)[0-9])|((1)[0-2]))(\-)([0-2][0-9]|(3)[0-1])$');

Route::get('/caixa/{caixa}', 'CaixaController@show')->name('caixa.show')
    ->where('caixa', '\b[0-9a-f]{8}\b-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-\b[0-9a-f]{12}\b');
    

// echo '<pre>';
// print_r(get_class_methods($routes));
// print_r($routes->getRoutesByName($strName));
// print_r('fim');
// die;