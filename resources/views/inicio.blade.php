@extends('layouts.main')

@section('subtitulo', 'Inicio')

@section('contenido')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-lg shadow-sm border border-stone-200">
        <h1 class="text-2xl font-bold text-stone-900">Bienvenido al Sistema de Black Mouth Coffee ☕</h1>
        <p class="text-stone-600 mt-1 text-sm">Gestión de productos, categorías, mesas y comandas de la cafetería.</p>
    </div>

    <!-- Tarjetas de Resumen -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-2xs">
            <span class="text-xs font-bold text-stone-500 uppercase">Productos Registrados</span>
            <p class="text-3xl font-bold text-stone-900 mt-1">{{ $totalProductos }}</p>
            <a href="{{ route('productos.index') }}" class="text-xs text-amber-700 font-semibold mt-2 inline-block">Ver productos &rarr;</a>
        </div>

        <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-2xs">
            <span class="text-xs font-bold text-stone-500 uppercase">Categorías</span>
            <p class="text-3xl font-bold text-stone-900 mt-1">{{ $totalCategorias }}</p>
            <a href="{{ route('categorias.index') }}" class="text-xs text-amber-700 font-semibold mt-2 inline-block">Ver categorías &rarr;</a>
        </div>

        <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-2xs">
            <span class="text-xs font-bold text-stone-500 uppercase">Mesas Libres</span>
            <p class="text-3xl font-bold text-stone-900 mt-1">{{ $mesasLibres }} / {{ $totalMesas }}</p>
            <a href="{{ route('mesas.index') }}" class="text-xs text-amber-700 font-semibold mt-2 inline-block">Ver mesas &rarr;</a>
        </div>

        <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-2xs">
            <span class="text-xs font-bold text-stone-500 uppercase">Pedidos de Hoy</span>
            <p class="text-3xl font-bold text-stone-900 mt-1">{{ $pedidosHoy }}</p>
            <a href="{{ route('pedidos.index') }}" class="text-xs text-amber-700 font-semibold mt-2 inline-block">Ver comandas &rarr;</a>
        </div>
    </div>
</div>
@endsection
