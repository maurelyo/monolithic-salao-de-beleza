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
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/relatorio', 'RelatorioController@index')->name('relatorio');

//Cliente Resource
Route::get('/cliente', 'ClienteController@index')->name('cliente.index');
Route::get('/cliente/cadastrar', 'ClienteController@create')->name('cliente.create');
Route::post('/cliente/cadastrar', 'ClienteController@store')->name('cliente.store');
Route::get('/cliente/{cliente}', 'ClienteController@destroy')->name('cliente.destroy');
Route::get('/cliente/{cliente}/editar', 'ClienteController@edit')->name('cliente.edit');

//Profissional Resource
Route::get('/profissional', 'ProfissionalController@index')->name('profissional.index');
Route::get('/profissional/cadastrar', 'ProfissionalController@create')->name('profissional.create');
Route::post('/profissional/cadastrar', 'ProfissionalController@store')->name('profissional.store');
Route::get('/profissional/{profissional}', 'ProfissionalController@destroy')->name('profissional.destroy');
Route::get('/profissional/{profissional}/editar', 'ProfissionalController@edit')->name('profissional.edit');
