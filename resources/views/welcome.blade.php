@extends('layouts.app')

@section('title', 'Inicio - Veterinaria')

@section('content')
<div class="space-y-6">
    <!-- Hero / Bienvenida -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Proyecto Veterinaria 🐾
        </h1>
        <p class="mt-2 text-gray-600">
            El entorno está listo y configurado con <strong class="text-indigo-600">Tailwind CSS</strong>, <strong class="text-emerald-600">Alpine.js</strong> y la estructura de vistas con <code class="bg-gray-100 px-2 py-0.5 rounded text-sm text-pink-600">@@yield</code> y <code class="bg-gray-100 px-2 py-0.5 rounded text-sm text-pink-600">@@extends</code>.
        </p>
    </div>

    <!-- Prueba interactiva de Alpine.js y Tailwind -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100" x-data="{ count: 0, showNotice: true }">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Comprobación de Alpine.js:</h2>
        <div class="flex items-center space-x-4">
            <button 
                @click="count++" 
                class="px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg shadow-sm hover:bg-indigo-700 transition">
                Hiciste clic: <span x-text="count" class="font-bold"></span> veces
            </button>
            <span class="text-sm text-gray-500">
                (Si el contador sube al hacer clic, Alpine.js está funcionando al 100%)
            </span>
        </div>

        <template x-if="count >= 5">
            <div class="mt-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm border border-green-200">
                🎉 ¡Alpine.js y Tailwind CSS están activos y funcionando correctamente!
            </div>
        </template>
    </div>
</div>
@endsection
