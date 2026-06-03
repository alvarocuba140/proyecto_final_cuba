<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Web\ProductoWebController;
use App\Http\Controllers\Web\CategoriaWebController;
use App\Http\Controllers\Web\MarcaWebController;
use App\Http\Controllers\Web\ProveedorWebController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    
    Route::get('/dashboard', function () {
        return redirect()->route('productos.index');
    })->name('dashboard');
    
    Route::resource('productos', ProductoWebController::class);
    
    Route::resource('categorias', CategoriaWebController::class);
    
    Route::resource('marcas', MarcaWebController::class);
    
    Route::resource('proveedores', ProveedorWebController::class);
});
