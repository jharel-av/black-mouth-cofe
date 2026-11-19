<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Black Mouth Academy Coffee Shop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-800 font-sans">
    <div class="min-h-screen flex"> <!-- Contenedor principal -->
        
        <!-- Sidebar -->
        <div class="w-64 bg-stone-950 text-white flex flex-col justify-between">
            <div>
                <!-- Logo -->
                <div class="text-white flex p-4 items-center gap-3 border-b border-stone-800">
                    <div class="bg-amber-600 rounded-xl p-2.5 text-xl font-bold flex items-center justify-center">
                        ☕
                    </div>
                    <div>
                        <div class="font-extrabold text-sm leading-tight text-amber-100">BLACK MOUTH</div>
                        <small class="text-[10px] text-amber-500 font-semibold tracking-wider uppercase">Academy & Coffee</small>
                    </div>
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
        </div>

        <!-- Contenido Principal -->
        <div class="flex-1 bg-stone-100 flex flex-col">
            <!-- Encabezado -->
            <div class="bg-white border-b border-stone-200 p-4 flex justify-between items-center px-6 shadow-2xs">
                <div>
                    Black Mouth Coffee | <span class="font-bold text-lg text-stone-900">@yield('subtitulo')</span>
                </div>
                <div>
                    @yield('boton-crear')
                </div>
            </div>

            <!-- Contenido dinámico -->
            <div class="p-6 flex-1">
                @yield('contenido')
            </div>
        </div>
    </div>
</body>
</html>
