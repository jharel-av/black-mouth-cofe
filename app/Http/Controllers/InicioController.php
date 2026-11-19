<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;

class InicioController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $totalCategorias = Categoria::count();
        $totalMesas = Mesa::count();
        $mesasLibres = Mesa::where('estado', 'libre')->count();
        $pedidosHoy = Pedido::whereDate('created_at', today())->count();

        return view('inicio', compact('totalProductos', 'totalCategorias', 'totalMesas', 'mesasLibres', 'pedidosHoy'));
    }
}
