<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PlatoController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('categorias',[CategoriaController::class, 'index']);
Route::get('categorias/create',[CategoriaController::class, 'create']);
Route::post('categorias/store',[CategoriaController::class, 'store']);
Route::get('categorias/show/{categorias}', [CategoriaController::class, 'show']);
Route::get('categorias/edit/{categorias}', [CategoriaController::class, 'edit']);
Route::put('categorias/update/{categorias}', [CategoriaController::class, 'update']);
Route::delete('categorias/delete/{categorias}', [CategoriaController::class, 'destroy']);

Route::get('platos', [PlatoController::class, 'index']);
Route::get('platos/create', [PlatoController::class, 'create']);
Route::post('platos/store', [PlatoController::class, 'store']);
Route::get('platos/show/{plato}', [PlatoController::class, 'show']);
Route::get('platos/edit/{plato}', [PlatoController::class, 'edit']);
Route::put('platos/update/{plato}', [PlatoController::class, 'update']);
Route::delete('platos/delete/{plato}', [PlatoController::class, 'destroy']);


