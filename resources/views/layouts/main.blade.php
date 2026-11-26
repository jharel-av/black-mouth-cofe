<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Mouth Academy Coffee Shop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-stone-100 text-stone-800 font-sans" x-data="{ menuAbierto: false }">
    <div class="min-h-screen flex"> <!-- Contenedor principal -->

        <!-- Fondo oscuro en móviles -->
        <div
            x-show="menuAbierto"
            x-cloak
            @click="menuAbierto = false"
            class="fixed inset-0 z-40 bg-stone-950/60 lg:hidden">
        </div>

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-stone-950 text-white flex flex-col justify-between transition-transform duration-300 ease-in-out lg:static lg:translate-x-0"
            :class="menuAbierto ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div>
                <!-- Logo -->
                <div class="text-white flex p-4 items-center justify-between gap-3 border-b border-stone-800">
                    <div class="flex items-center gap-3">
                        <div class="bg-amber-600 rounded-xl p-2.5 text-xl font-bold flex items-center justify-center">
                            ☕
                        </div>
                        <div>
                            <div class="font-extrabold text-sm leading-tight text-amber-100">BLACK MOUTH</div>
                            <small class="text-[10px] text-amber-500 font-semibold tracking-wider uppercase">Academy & Coffee</small>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="menuAbierto = false"
                        class="lg:hidden text-stone-400 hover:text-white p-1"
                        aria-label="Cerrar menú">
                        ✕
                    </button>
                </div>

                <!-- Menú del Sidebar -->
                <div class="p-4">
                    @include('layouts.partials.menu')
                </div>
            </div>

            <!-- Ubicación -->
            <div class="p-4 text-[11px] text-stone-400 border-t border-stone-900">
                <p class="font-semibold text-amber-400">📍 Plazuela de Burgos</p>
                <p>Chachapoyas, Amazonas</p>
            </div>
        </aside>

        <!-- Contenido Principal -->
        <div class="flex-1 min-w-0 bg-stone-100 flex flex-col">
            <!-- Encabezado -->
            <header class="bg-white border-b border-stone-200 p-4 flex flex-wrap justify-between items-center gap-3 px-4 sm:px-6 shadow-2xs">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="menuAbierto = true"
                        class="lg:hidden p-2 text-stone-700 hover:bg-stone-100 rounded-lg"
                        aria-label="Abrir menú">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="text-sm sm:text-base">
                        Black Mouth Coffee | <span class="font-bold text-base sm:text-lg text-stone-900">@yield('subtitulo')</span>
                    </div>
                </div>
                <div>
                    @yield('boton-crear')
                </div>
            </header>

            <!-- Contenido dinámico -->
            <main class="p-4 sm:p-6 flex-1">
                @yield('contenido')
            </main>
        </div>
    </div>
</body>
</html>
