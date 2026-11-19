<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

// Ruta Principal / Inicio
Route::get('/', [InicioController::class, 'index'])->name('inicio');

// Rutas de Categorías
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias');
Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
Route::get('/categorias/{id}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');

// Rutas de Productos
Route::get('/productos', [ProductoController::class, 'index'])->name('productos');
Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');

// Rutas de Mesas
Route::get('/mesas', [MesaController::class, 'index'])->name('mesas');
Route::get('/mesas/create', [MesaController::class, 'create'])->name('mesas.create');
Route::post('/mesas', [MesaController::class, 'store'])->name('mesas.store');
Route::get('/mesas/{id}/edit', [MesaController::class, 'edit'])->name('mesas.edit');
Route::put('/mesas/{id}', [MesaController::class, 'update'])->name('mesas.update');
Route::delete('/mesas/{id}', [MesaController::class, 'destroy'])->name('mesas.destroy');

// Rutas de Pedidos
Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos');
Route::get('/pedidos/create', [PedidoController::class, 'create'])->name('pedidos.create');
Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
Route::delete('/pedidos/{id}', [PedidoController::class, 'destroy'])->name('pedidos.destroy');
