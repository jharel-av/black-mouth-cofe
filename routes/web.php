<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

// Rutas protegidas del sistema (Fortify gestiona /login y /logout)
Route::middleware('auth')->group(function () {
    // Ruta Principal / Inicio
    Route::get('/', [InicioController::class, 'index'])->name('inicio');

    // Rutas Resource
    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::resource('productos', ProductoController::class)->except(['show']);
    Route::resource('mesas', MesaController::class)->except(['show']);
    Route::resource('pedidos', PedidoController::class)->only(['index', 'create', 'store', 'destroy']);
});
