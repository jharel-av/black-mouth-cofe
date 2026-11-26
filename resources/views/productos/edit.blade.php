@extends('layouts.main')

@section('subtitulo', 'Editar Producto')

@section('boton-crear')
<a href="{{ route('productos.index') }}" class="bg-stone-600 text-white px-4 py-2 rounded hover:bg-stone-500 text-sm font-semibold">
    &larr; Regresar
</a>
@endsection

@section('contenido')
<div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm border border-stone-200 w-full max-w-2xl">
    <h2 class="text-lg font-bold text-stone-900 mb-4">Editar Producto / Café</h2>

    <form action="{{ route('productos.update', $producto->id) }}" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col md:col-span-2">
            <label class="text-sm font-semibold text-stone-700 mb-1">Nombre del Producto *</label>
            <input type="text" name="nombre" value="{{ $producto->nombre }}" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Precio (S/) *</label>
            <input type="number" step="0.50" name="precio" value="{{ $producto->precio }}" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Categoría *</label>
            <select name="categoria_id" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ $producto->categoria_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icono }} {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col md:col-span-2">
            <label class="text-sm font-semibold text-stone-700 mb-1">Descripción / Notas de Cata</label>
            <textarea name="descripcion" rows="3" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">{{ $producto->descripcion }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 md:col-span-2 pt-2">
            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="disponible" value="1" {{ $producto->disponible ? 'checked' : '' }} class="rounded border-gray-300"/>
                <span>Disponible para la venta</span>
            </label>

            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="destacado" value="1" {{ $producto->destacado ? 'checked' : '' }} class="rounded border-gray-300"/>
                <span>Destacado de la casa (Especialidad)</span>
            </label>
        </div>

        <div class="md:col-span-2 pt-4">
            <button type="submit" class="w-full sm:w-auto bg-green-700 text-white px-5 py-2 rounded hover:bg-green-600 text-sm font-bold">
                Actualizar Producto
            </button>
        </div>
    </form>
</div>
@endsection
