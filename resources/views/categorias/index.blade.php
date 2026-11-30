@extends('layouts.main')

@section('subtitulo', 'Categorías')

@section('boton-crear')
<a href="{{ route('categorias.create') }}" class="bg-amber-700 text-white px-4 py-2 rounded hover:bg-amber-600 text-sm font-semibold">
    Crear Categoría
</a>
@endsection

@section('contenido')
<div class="space-y-4">
    <h1 class="text-xl font-bold text-stone-900">Lista de Categorías</h1>

    @if(session('correcto'))
    <div class="bg-green-600 text-white px-4 py-2 rounded mb-4 text-sm font-medium">
        {{ session('correcto') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-600 text-white px-4 py-2 rounded mb-4 text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <div class="w-full overflow-auto bg-white rounded-lg shadow-2xs border border-stone-200">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-stone-200 border-b border-stone-300 font-semibold text-stone-700">
                <tr>
                    <th class="py-2.5 px-4">ID</th>
                    <th class="py-2.5 px-4">Ícono</th>
                    <th class="py-2.5 px-4">Nombre de Categoría</th>
                    <th class="py-2.5 px-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categorias as $categoria)
                <tr class="border-b border-stone-200 hover:bg-stone-50">
                    <td class="py-2 px-4">{{ $categoria->id }}</td>
                    <td class="py-2 px-4 text-xl">{{ $categoria->icono ?? '-' }}</td>
                    <td class="py-2 px-4 font-semibold text-stone-800">{{ $categoria->nombre }}</td>
                    <td class="py-2 px-4 flex justify-center space-x-2">
                        <a href="{{ route('categorias.edit', $categoria->id) }}" class="px-3 py-1 bg-green-600 text-white rounded text-xs font-semibold hover:bg-green-500">
                            Editar
                        </a>

                        <button type="button" class="rounded px-3 py-1 bg-red-600 text-white text-xs font-semibold hover:bg-red-500" 
                            onclick="document.getElementById('modal-delete-{{ $categoria->id }}').classList.remove('hidden')">
                            Eliminar
                        </button>

                        <!-- Modal Confirmar Eliminar -->
                        <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center hidden" id="modal-delete-{{ $categoria->id }}">
                            <div class="bg-white p-5 rounded-lg shadow-lg max-w-sm w-full">
                                <h2 class="bg-red-500 text-white p-2 rounded text-sm font-bold">Confirmar Eliminación</h2>
                                <p class="px-2 mt-4 mb-4 text-sm text-stone-700">
                                    ¿Estás seguro de que deseas eliminar la categoría <strong>"{{ $categoria->nombre }}"</strong>?
                                </p>
                                <div class="bg-stone-100 p-2 rounded flex justify-end space-x-2">
                                    <button class="px-4 py-1 bg-stone-400 text-white rounded text-xs" onclick="document.getElementById('modal-delete-{{ $categoria->id }}').classList.add('hidden')">Cancelar</button>
                                    <form action="{{ route('categorias.destroy', $categoria->id) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-1 bg-red-600 text-white rounded text-xs font-bold">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
