@extends('layouts.main')

@section('subtitulo', 'Comandas / Pedidos')

@section('boton-crear')
<a href="{{ route('pedidos.create') }}" class="bg-amber-700 text-white px-4 py-2 rounded hover:bg-amber-600 text-sm font-semibold">
    Crear Pedido
</a>
@endsection

@section('contenido')
<div class="space-y-4">
    <h1 class="text-xl font-bold text-stone-900">Lista de Comandas y Pedidos</h1>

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
                    <th class="py-2.5 px-4"># Comanda</th>
                    <th class="py-2.5 px-4">Mesa / Entrega</th>
                    <th class="py-2.5 px-4">Cliente</th>
                    <th class="py-2.5 px-4">Detalle de Cafés/Platos</th>
                    <th class="py-2.5 px-4">Total</th>
                    <th class="py-2.5 px-4">Estado</th>
                    <th class="py-2.5 px-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pedidos as $pedido)
                <tr class="border-b border-stone-200 hover:bg-stone-50">
                    <td class="py-2.5 px-4 font-bold text-stone-900">#{{ $pedido->id }}</td>
                    <td class="py-2.5 px-4 font-semibold text-stone-800">
                        {{ $pedido->mesa?->numero ?? 'Para Llevar' }}
                    </td>
                    <td class="py-2.5 px-4 text-stone-700">{{ $pedido->cliente }}</td>
                    <td class="py-2.5 px-4 text-xs text-stone-600">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($pedido->detalles as $det)
                                <li>
                                    <strong>{{ $det->cantidad }}x</strong> {{ $det->producto->nombre }}
                                    @if($det->instrucciones)
                                        <span class="italic text-amber-700">({{ $det->instrucciones }})</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="py-2.5 px-4 font-bold text-stone-900">S/ {{ number_format($pedido->total, 2) }}</td>
                    <td class="py-2.5 px-4">
                        @if($pedido->estado === 'pendiente')
                            <span class="px-2 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-800">Pendiente</span>
                        @elseif($pedido->estado === 'en_preparacion')
                            <span class="px-2 py-0.5 rounded text-xs font-semibold bg-amber-100 text-amber-800">En Preparación</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-800">{{ ucfirst($pedido->estado) }}</span>
                        @endif
                    </td>
                    <td class="py-2.5 px-4 text-center">
                        <button type="button" class="rounded px-3 py-1 bg-red-600 text-white text-xs font-semibold hover:bg-red-500" 
                            onclick="document.getElementById('modal-delete-{{ $pedido->id }}').classList.remove('hidden')">
                            Eliminar
                        </button>

                        <!-- Modal Confirmar Eliminar -->
                        <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center hidden" id="modal-delete-{{ $pedido->id }}">
                            <div class="bg-white p-5 rounded-lg shadow-lg max-w-sm w-full text-left">
                                <h2 class="bg-red-500 text-white p-2 rounded text-sm font-bold">Confirmar Eliminación</h2>
                                <p class="px-2 mt-4 mb-4 text-sm text-stone-700">
                                    ¿Estás seguro de que deseas eliminar la comanda <strong>#{{ $pedido->id }}</strong>?
                                </p>
                                <div class="bg-stone-100 p-2 rounded flex justify-end space-x-2">
                                    <button class="px-4 py-1 bg-stone-400 text-white rounded text-xs" onclick="document.getElementById('modal-delete-{{ $pedido->id }}').classList.add('hidden')">Cancelar</button>
                                    <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="post">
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
