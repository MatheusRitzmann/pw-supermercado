<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProdutosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/produtos', [ProdutosController::class, 'listar']);
Route::get('/produtos/novo', 
    [ProdutosController::class, 'novo'])
    ->name('prod.novo');
Route::post('/produtos/novo/{id?}',
    [ProdutosController::class, 'salvar'])
    ->name('prod.salvar');
Route::get('/produtos/edit/{id}', 
    [ProdutosController::class, 'edit'])
    ->name('prod.edit');
Route::delete('/produtos/{id}', [ProdutosController::class, 'delete'])
    ->name('prod.delete');