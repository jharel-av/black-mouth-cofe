@extends('layouts.main')

@section('subtitulo', 'Nueva Mesa')

@section('boton-crear')
<a href="{{ route('mesas.index') }}" class="bg-stone-600 text-white px-4 py-2 rounded hover:bg-stone-500 text-sm font-semibold">
    &larr; Regresar
</a>
@endsection

@section('contenido')
<div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm border border-stone-200 w-full max-w-lg">
    <h2 class="text-lg font-bold text-stone-900 mb-4">Registrar Nueva Mesa</h2>

    <form action="{{ route('mesas.store') }}" method="post" class="grid grid-cols-1 gap-4">
        @csrf

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Número o Nombre de Mesa *</label>
            <input type="text" name="numero" placeholder="Ej. Mesa 6" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Capacidad (Personas) *</label>
            <input type="number" name="capacidad" value="4" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Ubicación</label>
            <select name="ubicacion" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                <option value="Salón Principal">Salón Principal</option>
                <option value="Terraza Plazuela">Terraza Plazuela</option>
                <option value="Barra Espresso">Barra Espresso</option>
            </select>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Estado Inicial</label>
            <select name="estado" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                <option value="libre">Libre</option>
                <option value="ocupada">Ocupada</option>
            </select>
        </div>

        <div>
            <button type="submit" class="w-full sm:w-auto bg-blue-700 text-white px-5 py-2 rounded hover:bg-blue-600 text-sm font-bold">
                Guardar Mesa
            </button>
        </div>
    </form>
</div>
@endsection
