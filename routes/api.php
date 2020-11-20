<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    'middleware' => ['api']
], function() {
    // Caixa
    Route::apiResource('caixa', 'API\CaixaController');
    // Route::get('/caixa/cadastrar', 'CaixaController@create')->name('caixa.create');
    // Route::post('/caixa/cadastrar', 'CaixaController@store')->name('caixa.store');
    // Route::get('/caixa/{caixa}', 'CaixaController@show')->name('caixa.show');
    // Route::put('/caixa/{caixa}', 'CaixaController@update')->name('caixa.update');
});

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
// });
