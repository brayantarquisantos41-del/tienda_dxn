<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductoApiController;
use App\Http\Controllers\Api\CategoriaApiController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('productos', ProductoApiController::class)->names('api.productos');
Route::apiResource('categorias', CategoriaApiController::class)->names('api.categorias');
