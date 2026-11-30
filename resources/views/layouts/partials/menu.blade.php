<nav class="text-stone-300 flex flex-col gap-2 text-sm font-medium">
    <a href="{{ route('inicio') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2.5 {{ request()->routeIs('inicio') ? 'bg-amber-600 text-white font-bold' : '' }}">
        <i class="fa-solid fa-house w-4 text-center"></i> Inicio
    </a>
    <a href="{{ route('productos.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2.5 {{ request()->routeIs('productos*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        <i class="fa-solid fa-mug-hot w-4 text-center"></i> Productos / Cafés
    </a>
    <a href="{{ route('categorias.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2.5 {{ request()->routeIs('categorias*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        <i class="fa-solid fa-tags w-4 text-center"></i> Categorías
    </a>
    <a href="{{ route('mesas.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2.5 {{ request()->routeIs('mesas*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        <i class="fa-solid fa-chair w-4 text-center"></i> Mesas
    </a>
    <a href="{{ route('pedidos.index') }}" @click="menuAbierto = false" class="px-3 py-2 rounded-lg hover:bg-stone-900 hover:text-white transition flex items-center gap-2.5 {{ request()->routeIs('pedidos*') ? 'bg-amber-600 text-white font-bold' : '' }}">
        <i class="fa-solid fa-receipt w-4 text-center"></i> Comandas / Pedidos
    </a>
</nav>
