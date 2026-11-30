<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Blackmouth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-800 font-sans min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden">
        <!-- Encabezado con identidad de la cafetería -->
        <div class="bg-stone-950 text-white p-6 border-b border-stone-800">
            <div class="font-extrabold text-lg tracking-wide text-amber-100">Blackmouth</div>
        </div>

        <!-- Formulario de Login -->
        <div class="p-6 sm:p-8">
            <h1 class="text-xl font-bold text-stone-900 mb-1">Iniciar Sesión</h1>
            <p class="text-sm text-stone-500 mb-6">Ingresa tu correo y contraseña para acceder al sistema.</p>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div class="flex flex-col">
                    <label for="email" class="text-sm font-semibold text-stone-700 mb-1">Correo electrónico</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@example.com"
                        required
                        autofocus
                        class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600"
                    />
                </div>

                <div class="flex flex-col">
                    <label for="password" class="text-sm font-semibold text-stone-700 mb-1">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600"
                    />
                </div>

                <button
                    type="submit"
                    class="w-full bg-amber-600 text-white py-2.5 px-4 rounded-lg hover:bg-amber-700 transition text-sm font-bold cursor-pointer">
                    Ingresar
                </button>
            </form>
        </div>
    </div>
</body>
</html>
