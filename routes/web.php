<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('catalogo');
});

Route::get('/catalogo', [ProductoController::class, 'catalogo'])->name('catalogo');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('productos', ProductoController::class);
    Route::resource('categorias', CategoriaController::class)->except('show');
});