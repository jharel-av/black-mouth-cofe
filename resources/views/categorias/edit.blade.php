@extends('layouts.main')

@section('subtitulo', 'Editar Categoría')

@section('boton-crear')
<a href="{{ route('categorias.index') }}" class="bg-stone-600 text-white px-4 py-2 rounded hover:bg-stone-500 text-sm font-semibold">
    &larr; Regresar
</a>
@endsection

@section('contenido')
<div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm border border-stone-200 w-full max-w-lg">
    <h2 class="text-lg font-bold text-stone-900 mb-4">Editar Categoría</h2>

    <form action="{{ route('categorias.update', $categoria->id) }}" method="post" class="grid grid-cols-1 gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Nombre de la Categoría *</label>
            <input type="text" name="nombre" value="{{ $categoria->nombre }}" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Ícono o Emoji</label>
            <input type="text" name="icono" value="{{ $categoria->icono }}" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
        </div>

        <div>
            <button type="submit" class="w-full sm:w-auto bg-green-700 text-white px-5 py-2 rounded hover:bg-green-600 text-sm font-bold">
                Actualizar Categoría
            </button>
        </div>
    </form>
</div>
@endsection
