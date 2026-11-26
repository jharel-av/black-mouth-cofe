<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Exception;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->get();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::get();

        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        try {
            $producto = new Producto;
            $producto->nombre = $request->nombre;
            $producto->descripcion = $request->descripcion;
            $producto->precio = $request->precio;
            $producto->categoria_id = $request->categoria_id;
            $producto->disponible = $request->has('disponible');
            $producto->destacado = $request->has('destacado');
            $producto->save();

            return redirect()->route('productos.index')->with('correcto', 'Producto creado correctamente');
        } catch (Exception $e) {
            return redirect()->route('productos.index')->with('error', 'Error al crear el producto');
        }
    }

    public function edit($id)
    {
        $producto = Producto::find($id);
        $categorias = Categoria::get();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        try {
            $producto = Producto::find($id);
            $producto->nombre = $request->nombre;
            $producto->descripcion = $request->descripcion;
            $producto->precio = $request->precio;
            $producto->categoria_id = $request->categoria_id;
            $producto->disponible = $request->has('disponible');
            $producto->destacado = $request->has('destacado');
            $producto->save();

            return redirect()->route('productos.index')->with('correcto', 'Producto actualizado correctamente');
        } catch (Exception $e) {
            return redirect()->route('productos.index')->with('error', 'Error al actualizar el producto');
        }
    }

    public function destroy($id)
    {
        $producto = Producto::find($id);
        $producto->delete();

        return redirect()->route('productos.index')->with('correcto', 'Producto eliminado correctamente');
    }
}
