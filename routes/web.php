<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
Route::get('/', function () {
    return redirect()->route('catalogo');
});
route::get('/catalogo', [ProductoController::class, 'catalogo'])->name('catalogo');
route::resource('productos', ProductoController::class);
route::resource('categorias', CategoriaController::class);