<nav class="text-stone-300 flex flex-col gap-2 text-sm font-medium">
    <a href="{{ route('inicio') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2 {{ request()->routeIs('inicio') ? 'bg-amber-600 text-white font-bold' : '' }}">
        🏠 Inicio
    </a>
    <a href="{{ route('productos.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2 {{ request()->routeIs('productos*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        ☕ Productos / Cafés
    </a>
    <a href="{{ route('categorias.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2 {{ request()->routeIs('categorias*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        🏷️ Categorías
    </a>
    <a href="{{ route('mesas.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2 {{ request()->routeIs('mesas*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        🪑 Mesas
    </a>
    <a href="{{ route('pedidos.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2 {{ request()->routeIs('pedidos*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        📋 Comandas / Pedidos
    </a>
</nav>
