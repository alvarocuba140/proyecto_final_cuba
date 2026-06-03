<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductoController;
use App\Http\Controllers\API\CategoriaController;
use App\Http\Controllers\API\MarcaController;
use App\Http\Controllers\API\ProveedorController;

Route::prefix('v1')->as('api.v1.')->group(function () {
    Route::get('productos/categoria/{categoria}', [ProductoController::class, 'porCategoria'])->name('productos.categoria');
    Route::get('productos/marca/{marca}', [ProductoController::class, 'porMarca'])->name('productos.marca');
    Route::get('productos/stock/bajo', [ProductoController::class, 'stockBajo'])->name('productos.stock-bajo');
    Route::apiResource('productos', ProductoController::class);

    Route::apiResource('categorias', CategoriaController::class);
    Route::apiResource('marcas', MarcaController::class);
    Route::apiResource('proveedores', ProveedorController::class);
});
