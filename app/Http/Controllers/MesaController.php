<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Exception;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::get();

        return view('mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        try {
            $mesa = new Mesa;
            $mesa->numero = $request->numero;
            $mesa->capacidad = $request->capacidad;
            $mesa->ubicacion = $request->ubicacion;
            $mesa->estado = $request->estado ?? 'libre';
            $mesa->save();

            return redirect()->route('mesas.index')->with('correcto', 'Mesa registrada correctamente');
        } catch (Exception $e) {
            return redirect()->route('mesas.index')->with('error', 'Error al registrar la mesa');
        }
    }

    public function edit($id)
    {
        $mesa = Mesa::find($id);

        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, $id)
    {
        try {
            $mesa = Mesa::find($id);
            $mesa->numero = $request->numero;
            $mesa->capacidad = $request->capacidad;
            $mesa->ubicacion = $request->ubicacion;
            $mesa->estado = $request->estado;
            $mesa->save();

            return redirect()->route('mesas.index')->with('correcto', 'Mesa actualizada correctamente');
        } catch (Exception $e) {
            return redirect()->route('mesas.index')->with('error', 'Error al actualizar la mesa');
        }
    }

    public function destroy($id)
    {
        $mesa = Mesa::find($id);
        $mesa->delete();

        return redirect()->route('mesas.index')->with('correcto', 'Mesa eliminada correctamente');
    }
}
