<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Barista Hub') | Black Mouth Academy Coffee</title>

    <!-- Tailwind CSS y Alpine.js cargados mediante Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="h-full font-sans antialiased text-stone-800 flex" x-data="{ sidebarOpen: false }">

    <!-- Backdrop para móviles -->
    <div 
        x-show="sidebarOpen" 
        x-cloak 
        @click="sidebarOpen = false" 
        class="fixed inset-0 z-40 bg-stone-950/60 backdrop-blur-xs lg:hidden transition-opacity">
    </div>

    <!-- Menú Lateral Estilo Café de Especialidad (Dark Roast / Espresso) -->
    <aside 
        class="fixed inset-y-0 left-0 z-50 w-64 bg-stone-950 text-stone-200 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto"
        :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0'">
        
        <!-- Logo y Nombre de la Cafetería -->
        <div class="h-20 flex items-center justify-between px-6 bg-stone-900 border-b border-stone-800">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                <span class="w-11 h-11 rounded-2xl bg-amber-600 text-white flex items-center justify-center font-bold text-2xl shadow-md shadow-amber-600/30 group-hover:scale-105 transition-transform">
                    ☕
                </span>
                <div>
                    <span class="font-extrabold text-base text-amber-100 tracking-wide block leading-tight">
                        BLACK MOUTH
                    </span>
                    <span class="text-[10px] text-amber-500 font-semibold tracking-widest uppercase">Academy & Coffee</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-stone-400 hover:text-white p-1">
                ✕
            </button>
        </div>

        <!-- Opciones de Navegación -->
        <nav class="flex-1 px-4 py-5 space-y-6 overflow-y-auto text-sm">
            <!-- Grupo: Operaciones -->
            <div>
                <span class="px-3 text-[11px] font-bold text-amber-500/80 uppercase tracking-widest">Operaciones</span>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-amber-600 text-white shadow-xs shadow-amber-600/30' : 'text-stone-300 hover:bg-stone-900 hover:text-white' }}">
                        <span class="mr-3 text-lg">⚡</span>
                        <span>Barra & Comandas</span>
                    </a>
                    <a href="{{ route('carta') }}" target="_blank" class="flex items-center px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 hover:text-white transition-all group">
                        <span class="mr-3 text-lg">📱</span>
                        <span class="flex-1">Carta Digital QR</span>
                        <span class="text-[10px] bg-amber-500/20 text-amber-300 px-1.5 py-0.5 rounded font-mono group-hover:bg-amber-500 group-hover:text-stone-950 transition">Ver</span>
                    </a>
                </div>
            </div>

            <!-- Grupo: Gestión del Local -->
            <div>
                <span class="px-3 text-[11px] font-bold text-amber-500/80 uppercase tracking-widest">Local & Café</span>
                <div class="mt-2 space-y-1">
                    <a href="#mesas" class="flex items-center px-3.5 py-2 rounded-xl text-stone-300 hover:bg-stone-900 hover:text-white transition-all">
                        <span class="mr-3 text-base">🪑</span>
                        <span>Mesas y Terraza</span>
                    </a>
                    <a href="#catalogo" class="flex items-center px-3.5 py-2 rounded-xl text-stone-300 hover:bg-stone-900 hover:text-white transition-all">
                        <span class="mr-3 text-base">🏷️</span>
                        <span>Carta de Cafés</span>
                    </a>
                </div>
            </div>

            <!-- Información del Local -->
            <div class="p-3.5 rounded-xl bg-stone-900/60 border border-stone-800 text-xs text-stone-400 space-y-1">
                <p class="font-semibold text-amber-400">📍 Plazuela de Burgos</p>
                <p>Chachapoyas, Amazonas</p>
                <p class="text-[11px] text-stone-500 pt-1">Calificación: ★ 4.9 en Google</p>
            </div>
        </nav>

        <!-- Pie de Usuario: Barista -->
        <div class="p-4 bg-stone-900 border-t border-stone-800 flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-amber-600/20 border border-amber-500/30 text-amber-400 flex items-center justify-center font-bold text-sm">
                BM
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">Barista de Turno</p>
                <p class="text-xs text-amber-500 truncate">Black Mouth Academy</p>
            </div>
        </div>
    </aside>

    <!-- Contenedor Principal -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Header Superior -->
        <header class="min-h-16 py-2 bg-white border-b border-stone-200/80 px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2 sticky top-0 z-30 shadow-2xs">
            <div class="flex items-center space-x-4">
                <button 
                    @click="sidebarOpen = true" 
                    type="button" 
                    class="lg:hidden p-2 text-stone-600 hover:bg-stone-100 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h1 class="text-lg font-bold text-stone-900 tracking-tight">
                        @yield('title', 'Comandas & Barra')
                    </h1>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="flex items-center space-x-3">
                <a 
                    href="{{ route('carta') }}" 
                    target="_blank" 
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition">
                    <span>📲</span> Abrir Carta Cliente (QR)
                </a>

                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                    Barra Abierta
                </span>
            </div>
        </header>

        <!-- Mensajes Flash -->
        @if(session('success'))
            <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between" x-data="{ show: true }" x-show="show">
                <div class="flex items-center space-x-2">
                    <span class="text-emerald-500 text-lg">✓</span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 text-xs font-bold">✕</button>
            </div>
        @endif

        <!-- Contenido -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
