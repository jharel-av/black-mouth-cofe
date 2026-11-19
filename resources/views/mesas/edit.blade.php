@extends('layouts.main')

@section('subtitulo', 'Editar Mesa')

@section('boton-crear')
<a href="{{ route('mesas') }}" class="bg-stone-600 text-white px-4 py-2 rounded hover:bg-stone-500 text-sm font-semibold">
    &larr; Regresar
</a>
@endsection

@section('contenido')
<div class="bg-white p-6 rounded-lg shadow-sm border border-stone-200 max-w-lg">
    <h2 class="text-lg font-bold text-stone-900 mb-4">Editar Mesa</h2>

    <form action="{{ route('mesas.update', $mesa->id) }}" method="post" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Número o Nombre de Mesa *</label>
            <input type="text" name="numero" value="{{ $mesa->numero }}" required class="border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Capacidad (Personas) *</label>
            <input type="number" name="capacidad" value="{{ $mesa->capacidad }}" required class="border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Ubicación</label>
            <select name="ubicacion" class="border border-gray-300 rounded px-3 py-1.5 text-sm">
                <option value="Salón Principal" {{ $mesa->ubicacion === 'Salón Principal' ? 'selected' : '' }}>Salón Principal</option>
                <option value="Terraza Plazuela" {{ $mesa->ubicacion === 'Terraza Plazuela' ? 'selected' : '' }}>Terraza Plazuela</option>
                <option value="Barra Espresso" {{ $mesa->ubicacion === 'Barra Espresso' ? 'selected' : '' }}>Barra Espresso</option>
            </select>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Estado</label>
            <select name="estado" class="border border-gray-300 rounded px-3 py-1.5 text-sm">
                <option value="libre" {{ $mesa->estado === 'libre' ? 'selected' : '' }}>Libre</option>
                <option value="ocupada" {{ $mesa->estado === 'ocupada' ? 'selected' : '' }}>Ocupada</option>
            </select>
        </div>

        <div>
            <button type="submit" class="bg-green-700 text-white px-5 py-2 rounded hover:bg-green-600 text-sm font-bold">
                Actualizar Mesa
            </button>
        </div>
    </form>
</div>
@endsection
