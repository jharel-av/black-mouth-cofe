<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Exception;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::get();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        try {
            $categoria = new Categoria;
            $categoria->nombre = $request->nombre;
            $categoria->icono = $request->icono;
            $categoria->save();

            return redirect()->route('categorias.index')->with('correcto', 'Categoría creada correctamente');
        } catch (Exception $e) {
            return redirect()->route('categorias.index')->with('error', 'Error al crear la categoría');
        }
    }

    public function edit($id)
    {
        $categoria = Categoria::find($id);

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        try {
            $categoria = Categoria::find($id);
            $categoria->nombre = $request->nombre;
            $categoria->icono = $request->icono;
            $categoria->save();

            return redirect()->route('categorias.index')->with('correcto', 'Categoría actualizada correctamente');
        } catch (Exception $e) {
            return redirect()->route('categorias.index')->with('error', 'Error al actualizar la categoría');
        }
    }

    public function destroy($id)
    {
        $categoria = Categoria::find($id);
        $categoria->delete();

        return redirect()->route('categorias.index')->with('correcto', 'Categoría eliminada correctamente');
    }
}
