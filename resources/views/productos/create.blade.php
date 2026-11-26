@extends('layouts.main')

@section('subtitulo', 'Nuevo Producto')

@section('boton-crear')
<a href="{{ route('productos.index') }}" class="bg-stone-600 text-white px-4 py-2 rounded hover:bg-stone-500 text-sm font-semibold">
    &larr; Regresar
</a>
@endsection

@section('contenido')
<div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm border border-stone-200 w-full max-w-2xl">
    <h2 class="text-lg font-bold text-stone-900 mb-4">Registrar Nuevo Café / Producto</h2>

    <form action="{{ route('productos.store') }}" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf

        <div class="flex flex-col md:col-span-2">
            <label class="text-sm font-semibold text-stone-700 mb-1">Nombre del Producto *</label>
            <input type="text" name="nombre" placeholder="Ej. Flat White Doble" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Precio (S/) *</label>
            <input type="number" step="0.50" name="precio" placeholder="Ej. 11.00" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Categoría *</label>
            <select name="categoria_id" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                <option value="">Seleccione una categoría</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->icono }} {{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col md:col-span-2">
            <label class="text-sm font-semibold text-stone-700 mb-1">Descripción / Notas de Cata</label>
            <textarea name="descripcion" rows="3" placeholder="Ej. Extracción con café de Rodríguez de Mendoza, notas achocolatadas..." class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"></textarea>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 md:col-span-2 pt-2">
            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="disponible" value="1" checked class="rounded border-gray-300"/>
                <span>Disponible para la venta</span>
            </label>

            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="destacado" value="1" class="rounded border-gray-300"/>
                <span>Destacado de la casa (Especialidad)</span>
            </label>
        </div>

        <div class="md:col-span-2 pt-4">
            <button type="submit" class="w-full sm:w-auto bg-blue-700 text-white px-5 py-2 rounded hover:bg-blue-600 text-sm font-bold">
                Guardar Producto
            </button>
        </div>
    </form>
</div>
@endsection
