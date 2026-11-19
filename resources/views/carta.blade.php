<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carta Digital | Black Mouth Academy Coffee Shop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body 
    class="h-full font-sans antialiased text-stone-800 bg-stone-100" 
    x-data="{ 
        categoriaActiva: {{ $categorias->first()?->id ?? 1 }},
        carrito: [],
        mesaSeleccionada: '',
        nombreCliente: '',
        modalCarrito: false,
        agregar(prod) {
            const index = this.carrito.findIndex(i => i.id === prod.id);
            if (index > -1) {
                this.carrito[index].cantidad++;
            } else {
                this.carrito.push({ ...prod, cantidad: 1, instrucciones: '' });
            }
        },
        quitar(index) {
            if (this.carrito[index].cantidad > 1) {
                this.carrito[index].cantidad--;
            } else {
                this.carrito.splice(index, 1);
            }
        },
        total() {
            return this.carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
        },
        enviarWhatsApp() {
            let texto = '¡Hola Black Mouth Coffee! 👋 Deseo realizar este pedido:\n\n';
            if (this.mesaSeleccionada) texto += '📍 ' + this.mesaSeleccionada + '\n';
            if (this.nombreCliente) texto += '👤 Cliente: ' + this.nombreCliente + '\n\n';
            texto += '☕ *Detalle de mi pedido:*\n';
            this.carrito.forEach(i => {
                texto += '• ' + i.cantidad + 'x ' + i.nombre + ' (S/ ' + (i.precio * i.cantidad).toFixed(2) + ')';
                if (i.instrucciones) texto += ' [' + i.instrucciones + ']';
                texto += '\n';
            });
            texto += '\n💰 *Total a pagar: S/ ' + this.total().toFixed(2) + '*\n';
            texto += '¡Muchas gracias!';
            const url = 'https://wa.me/51941852963?text=' + encodeURIComponent(texto);
            window.open(url, '_blank');
        }
    }">

    <!-- Barra Superior Móvil -->
    <header class="bg-stone-950 text-white sticky top-0 z-30 shadow-md">
        <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <span class="text-2xl">☕</span>
                <div>
                    <h1 class="font-extrabold text-sm tracking-wide text-amber-200 leading-tight">BLACK MOUTH</h1>
                    <p class="text-[10px] text-amber-500 font-semibold tracking-widest uppercase">Academy & Coffee · Chacha</p>
                </div>
            </div>

            <!-- Botón Flotante de Carrito -->
            <button 
                @click="modalCarrito = true" 
                class="relative px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold flex items-center space-x-1.5 shadow-md shadow-amber-600/30 transition">
                <span>🛒 Ver Pedido</span>
                <template x-if="carrito.length > 0">
                    <span class="w-5 h-5 rounded-full bg-white text-stone-900 text-[11px] font-black flex items-center justify-center" x-text="carrito.reduce((sum, i) => sum + i.cantidad, 0)"></span>
                </template>
            </button>
        </div>

        <!-- Banner de Ubicación y Calidad -->
        <div class="bg-stone-900 px-4 py-1.5 text-center text-[11px] text-stone-400 border-t border-stone-800">
            📍 Plazuela de Burgos · Café de Especialidad 100% Amazonas
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-6 pb-24 space-y-6">

        <!-- Selector de Categorías (Pestañas con scroll horizontal) -->
        <div class="flex items-center space-x-2 overflow-x-auto pb-2 scrollbar-none">
            @foreach($categorias as $cat)
                <button 
                    @click="categoriaActiva = {{ $cat->id }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all flex items-center space-x-1.5"
                    :class="categoriaActiva === {{ $cat->id }} ? 'bg-stone-900 text-amber-400 shadow-xs' : 'bg-white text-stone-600 hover:bg-stone-200'">
                    <span>{{ $cat->icono ?? '☕' }}</span>
                    <span>{{ $cat->nombre }}</span>
                </button>
            @endforeach
        </div>

        <!-- Lista de Productos por Categoría -->
        @foreach($categorias as $cat)
            <div x-show="categoriaActiva === {{ $cat->id }}" class="space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-stone-200">
                    <h2 class="font-extrabold text-stone-900 text-base flex items-center gap-1.5">
                        <span>{{ $cat->icono ?? '☕' }}</span>
                        <span>{{ $cat->nombre }}</span>
                    </h2>
                    <span class="text-xs text-stone-500">{{ $cat->productos->count() }} opciones</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($cat->productos as $producto)
                        <div class="bg-white rounded-2xl p-4 border border-stone-200 shadow-2xs flex flex-col justify-between hover:border-amber-400 transition">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-stone-900 text-sm leading-snug">{{ $producto->nombre }}</h3>
                                    <span class="font-black text-sm text-stone-900 whitespace-nowrap">
                                        S/ {{ number_format($producto->precio, 2) }}
                                    </span>
                                </div>
                                @if($producto->descripcion)
                                    <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $producto->descripcion }}</p>
                                @endif
                            </div>

                            <div class="mt-4 pt-2 border-t border-stone-100 flex items-center justify-between">
                                @if($producto->destacado)
                                    <span class="text-[10px] font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded-md">★ Especialidad</span>
                                @else
                                    <span></span>
                                @endif

                                <button 
                                    @click="agregar({ id: {{ $producto->id }}, nombre: '{{ $producto->nombre }}', precio: {{ $producto->precio }} })"
                                    class="px-3 py-1.5 bg-stone-900 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1">
                                    <span>＋</span> Agregar
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-2 text-xs text-stone-400 py-6 text-center">No hay productos en esta sección.</p>
                    @endforelse
                </div>
            </div>
        @endforeach

    </main>

    <!-- Modal del Carrito / Finalizar Pedido -->
    <div 
        x-show="modalCarrito" 
        x-cloak 
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-stone-950/60 backdrop-blur-xs">

        <div 
            @click.outside="modalCarrito = false"
            class="bg-white rounded-t-3xl sm:rounded-2xl w-full max-w-lg shadow-2xl border border-stone-200 overflow-hidden max-h-[90vh] flex flex-col">

            <div class="px-6 py-4 bg-stone-900 text-white flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-xl">☕</span>
                    <h3 class="font-bold text-base">Tu Pedido en Black Mouth</h3>
                </div>
                <button @click="modalCarrito = false" class="text-stone-400 hover:text-white text-lg font-bold">✕</button>
            </div>

            <!-- Contenido del Carrito -->
            <div class="p-6 overflow-y-auto flex-1 space-y-4">
                <template x-if="carrito.length === 0">
                    <div class="py-8 text-center text-stone-400">
                        <span class="text-4xl block mb-2">🛒</span>
                        <p class="text-sm font-semibold">Tu carrito está vacío</p>
                        <p class="text-xs">Elige tus cafés y postres favoritos de la carta.</p>
                    </div>
                </template>

                <template x-if="carrito.length > 0">
                    <div class="space-y-4">
                        <!-- Lista de Ítems -->
                        <div class="space-y-3">
                            <template x-for="(item, idx) in carrito" :key="idx">
                                <div class="p-3 bg-stone-50 border border-stone-200 rounded-xl space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1 pr-2">
                                            <p class="text-xs font-bold text-stone-900" x-text="item.nombre"></p>
                                            <p class="text-[11px] text-stone-500 font-mono" x-text="'S/ ' + (item.precio * item.cantidad).toFixed(2)"></p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <button @click="quitar(idx)" class="w-7 h-7 rounded-lg bg-stone-200 hover:bg-stone-300 font-bold text-xs flex items-center justify-center">-</button>
                                            <span class="text-xs font-bold px-1" x-text="item.cantidad"></span>
                                            <button @click="item.cantidad++" class="w-7 h-7 rounded-lg bg-stone-200 hover:bg-stone-300 font-bold text-xs flex items-center justify-center">+</button>
                                        </div>
                                    </div>
                                    <input 
                                        type="text" 
                                        x-model="item.instrucciones" 
                                        placeholder="Nota: ej. sin azúcar, leche deslactosada..." 
                                        class="w-full px-2.5 py-1 text-[11px] bg-white border border-stone-200 rounded-lg">
                                </div>
                            </template>
                        </div>

                        <!-- Datos del Comensal -->
                        <div class="space-y-3 pt-3 border-t border-stone-200">
                            <div>
                                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                                    ¿En qué mesa te encuentras?
                                </label>
                                <select x-model="mesaSeleccionada" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl">
                                    <option value="">Para llevar / Barra</option>
                                    @foreach($mesas as $m)
                                        <option value="{{ $m->numero }} ({{ $m->ubicacion }})">{{ $m->numero }} — {{ $m->ubicacion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                                    Tu Nombre (Para llamarte cuando esté listo)
                                </label>
                                <input type="text" x-model="nombreCliente" placeholder="Ej. Camila" class="w-full px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl">
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="pt-3 border-t border-stone-200 flex items-center justify-between">
                            <span class="text-sm font-bold text-stone-700">Total a pagar:</span>
                            <span class="text-xl font-black text-stone-900 font-mono" x-text="'S/ ' + total().toFixed(2)"></span>
                        </div>

                        <!-- Botón de Pedido por WhatsApp -->
                        <button 
                            @click="enviarWhatsApp()" 
                            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md flex items-center justify-center space-x-2 transition">
                            <span>📲</span>
                            <span>Enviar Pedido Directo a WhatsApp</span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

</body>
</html>
