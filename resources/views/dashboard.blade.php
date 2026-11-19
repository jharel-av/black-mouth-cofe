@extends('layouts.app')

@section('title', 'Control de Comandas y Barra')

@section('content')
<div class="space-y-6" x-data="{ modalNuevoPedido: false }">

    <!-- 1. Encabezado con Métricas Clave de la Cafetería -->
    <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-md bg-stone-900 text-amber-400">ESPECIALIDAD</span>
                <span class="text-xs font-medium text-stone-500">Chachapoyas · Plazuela de Burgos</span>
            </div>
            <h2 class="text-2xl font-black text-stone-900 tracking-tight mt-1 flex items-center gap-2">
                Barra & Extracciones en Vivo ☕
            </h2>
            <p class="text-stone-500 text-xs mt-0.5">
                {{ now()->isoFormat('dddd, D [de] MMMM') }} · Monitoreo de comandas y estado de mesas
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <button 
                @click="modalNuevoPedido = true" 
                type="button" 
                class="inline-flex items-center px-4 py-2.5 bg-amber-600 text-white font-semibold text-sm rounded-xl shadow-xs shadow-amber-600/30 hover:bg-amber-700 transition active:scale-95">
                <span class="mr-1.5 text-base leading-none">＋</span> Tomar Pedido en Barra
            </button>
            <a 
                href="{{ route('carta') }}" 
                target="_blank" 
                class="inline-flex items-center px-4 py-2.5 bg-stone-100 text-stone-700 font-semibold text-sm rounded-xl hover:bg-stone-200 transition">
                <span class="mr-1.5 text-base leading-none">📱</span> Ver Carta QR
            </a>
        </div>
    </div>

    <!-- 2. 4 Tarjetas KPI de la Cafetería -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- KPI 1: Comandas en marcha -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-stone-500 uppercase tracking-wider">Por Preparar / Servir</p>
                <p class="text-3xl font-black text-amber-600 mt-1">{{ $comandasActivas }}</p>
                <p class="text-xs text-stone-500 mt-1">Comandas en cola</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shadow-xs">
                ⏳
            </div>
        </div>

        <!-- KPI 2: Total Pedidos Hoy -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-stone-500 uppercase tracking-wider">Pedidos Atendidos</p>
                <p class="text-3xl font-black text-stone-900 mt-1">{{ $pedidosHoy }}</p>
                <p class="text-xs text-emerald-600 font-medium mt-1">Hoy en el local</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shadow-xs">
                ☕
            </div>
        </div>

        <!-- KPI 3: Ocupación de Mesas -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-stone-500 uppercase tracking-wider">Ocupación de Mesas</p>
                <p class="text-3xl font-black text-stone-900 mt-1">{{ $mesasOcupadas }} <span class="text-base text-stone-400 font-semibold">/ {{ $totalMesas }}</span></p>
                <p class="text-xs text-stone-500 mt-1">{{ $totalMesas - $mesasOcupadas }} mesas disponibles</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl shadow-xs">
                🪑
            </div>
        </div>

        <!-- KPI 4: Venta Total del Día -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-stone-500 uppercase tracking-wider">Ventas Cobradas</p>
                <p class="text-3xl font-black text-stone-900 mt-1">S/ {{ number_format($ventasHoy, 2) }}</p>
                <p class="text-xs text-stone-500 mt-1">Ley de Amazonía (Exonerado IGV)</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl shadow-xs">
                💰
            </div>
        </div>
    </div>

    <!-- 3. Comandas Activas en Tiempo Real (Kitchen & Bar Display) -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-stone-900 text-lg">Comandas de la Barra Espresso & Cocina</h3>
                <p class="text-xs text-stone-500">Haz clic en los botones para avanzar el estado del pedido</p>
            </div>
            <span class="text-xs font-bold text-amber-800 bg-amber-100 px-3 py-1 rounded-xl">
                En vivo
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($comandas as $pedido)
                <div class="bg-white rounded-2xl border border-stone-200 shadow-xs p-5 flex flex-col justify-between transition-all hover:border-amber-400">
                    <div>
                        <!-- Header de la tarjeta de comanda -->
                        <div class="flex items-start justify-between pb-3 border-b border-stone-100">
                            <div>
                                <span class="text-xs font-black text-stone-900 uppercase">
                                    {{ $pedido->mesa?->numero ?? 'PARA LLEVAR' }}
                                </span>
                                <p class="text-xs text-stone-500">{{ $pedido->cliente }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-stone-400 block font-mono">
                                    {{ $pedido->created_at->format('H:i') }}
                                </span>
                                <span class="text-[10px] text-stone-400">
                                    {{ $pedido->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>

                        <!-- Badge de Estado -->
                        <div class="my-3 flex items-center justify-between">
                            @if($pedido->estado === 'pendiente')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 animate-pulse">
                                    ● Pendiente
                                </span>
                            @elseif($pedido->estado === 'en_preparacion')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                                    ⏳ En Extracción / Cocina
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-900">
                                    ✓ Servido en Mesa
                                </span>
                            @endif

                            <span class="text-xs font-semibold text-stone-500 uppercase">
                                {{ $pedido->metodo_pago }}
                            </span>
                        </div>

                        <!-- Lista de Ítems del Pedido -->
                        <div class="space-y-2 py-2">
                            @foreach($pedido->detalles as $det)
                                <div class="text-xs bg-stone-50 p-2 rounded-xl border border-stone-100">
                                    <div class="flex justify-between font-bold text-stone-800">
                                        <span><strong class="text-amber-700 font-extrabold mr-1">{{ $det->cantidad }}x</strong> {{ $det->producto->nombre }}</span>
                                        <span class="text-stone-600">S/ {{ number_format($det->subtotal, 2) }}</span>
                                    </div>
                                    @if($det->instrucciones)
                                        <p class="text-[11px] text-amber-700 font-medium mt-0.5 italic">
                                            Nota: "{{ $det->instrucciones }}"
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($pedido->notas)
                            <p class="text-[11px] text-stone-400 italic pt-1">
                                Obs: {{ $pedido->notas }}
                            </p>
                        @endif
                    </div>

                    <!-- Footer con Total y Botones de Cambio de Estado -->
                    <div class="pt-4 mt-3 border-t border-stone-100">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-stone-500">Total a Cobrar:</span>
                            <span class="text-base font-black text-stone-900 font-mono">S/ {{ number_format($pedido->total, 2) }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            @if($pedido->estado === 'pendiente')
                                <form action="{{ route('pedidos.estado', $pedido) }}" method="POST" class="col-span-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="en_preparacion">
                                    <button type="submit" class="w-full py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                                        Preparar Café ☕
                                    </button>
                                </form>
                            @elseif($pedido->estado === 'en_preparacion')
                                <form action="{{ route('pedidos.estado', $pedido) }}" method="POST" class="col-span-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="entregado">
                                    <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                                        Marcar como Servido ✓
                                    </button>
                                </form>
                            @elseif($pedido->estado === 'entregado')
                                <form action="{{ route('pedidos.estado', $pedido) }}" method="POST" class="col-span-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="pagado">
                                    <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                                        Cobrar y Liberar Mesa 💰
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-white rounded-2xl p-12 text-center border border-stone-200">
                    <span class="text-4xl block mb-2">☕</span>
                    <h4 class="font-bold text-stone-700 text-base">No hay comandas pendientes</h4>
                    <p class="text-xs text-stone-400 mt-1">La barra está al día. Puedes registrar un nuevo pedido o usar la carta QR.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 4. Mapa de Mesas y Terraza (Plazuela de Burgos) -->
    <div id="mesas" class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-stone-900 text-base">Plano de Mesas (Salón, Terraza y Barra)</h3>
                <p class="text-xs text-stone-500">Estado actual del aforo en Black Mouth Academy</p>
            </div>
            <div class="flex items-center space-x-3 text-xs">
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-1.5"></span> Libre</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 mr-1.5"></span> Ocupada</span>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @foreach($mesas as $mesa)
                <div class="p-4 rounded-xl border text-center transition-all {{ $mesa->estado === 'ocupada' ? 'bg-amber-50/50 border-amber-300' : 'bg-stone-50 border-stone-200 hover:border-emerald-300' }}">
                    <span class="text-xl block mb-1">🪑</span>
                    <p class="font-extrabold text-stone-900 text-sm">{{ $mesa->numero }}</p>
                    <p class="text-[11px] text-stone-500">{{ $mesa->ubicacion }}</p>
                    <span class="inline-block mt-2 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $mesa->estado === 'ocupada' ? 'bg-amber-200 text-amber-900' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $mesa->estado }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 5. Modal Interactivo: Tomar Nuevo Pedido en Barra (Alpine.js) -->
    <div 
        x-show="modalNuevoPedido" 
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60 backdrop-blur-xs"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">

        <div 
            @click.outside="modalNuevoPedido = false"
            class="bg-white rounded-2xl w-full max-w-xl shadow-2xl border border-stone-200 overflow-hidden transform transition-all"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">

            <!-- Encabezado Modal -->
            <div class="px-6 py-4 bg-stone-900 text-white flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-xl">☕</span>
                    <h3 class="font-bold text-base">Nuevo Pedido en Barra / Salón</h3>
                </div>
                <button @click="modalNuevoPedido = false" class="text-stone-400 hover:text-white text-lg font-bold">✕</button>
            </div>

            <!-- Formulario de Pedido -->
            <form action="{{ route('pedidos.store') }}" method="POST" class="p-6 space-y-4" x-data="{ items: [{ producto_id: '', cantidad: 1, instrucciones: '' }] }">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Cliente -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Nombre del Cliente *
                        </label>
                        <input type="text" name="cliente" required placeholder="Ej. Camila Vargas" class="w-full px-3 py-2 text-sm bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:border-amber-600 focus:outline-hidden">
                    </div>

                    <!-- Mesa -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Ubicación / Mesa
                        </label>
                        <select name="mesa_id" class="w-full px-3 py-2 text-sm bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:border-amber-600 focus:outline-hidden">
                            <option value="">Para llevar (Sin mesa)</option>
                            @foreach($mesas as $m)
                                <option value="{{ $m->id }}">{{ $m->numero }} ({{ $m->ubicacion }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Tipo -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Tipo de Entrega
                        </label>
                        <select name="tipo" class="w-full px-3 py-2 text-sm bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:border-amber-600 focus:outline-hidden">
                            <option value="mesa">Consumo en Mesa</option>
                            <option value="para_llevar">Para Llevar (Takeaway)</option>
                        </select>
                    </div>

                    <!-- Método de Pago -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Método de Pago
                        </label>
                        <select name="metodo_pago" class="w-full px-3 py-2 text-sm bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:border-amber-600 focus:outline-hidden">
                            <option value="yape">Yape / Plin</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="tarjeta">Tarjeta (POS)</option>
                        </select>
                    </div>
                </div>

                <!-- Lista Dinámica de Ítems (Alpine.js) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                            Productos a Ordenar *
                        </label>
                        <button 
                            @click="items.push({ producto_id: '', cantidad: 1, instrucciones: '' })" 
                            type="button" 
                            class="text-xs font-bold text-amber-700 hover:text-amber-800">
                            ＋ Agregar otro ítem
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="p-3 bg-stone-50 border border-stone-200 rounded-xl space-y-2">
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="col-span-2">
                                        <select :name="'items[' + index + '][producto_id]'" required class="w-full px-2.5 py-1.5 text-xs bg-white border border-stone-200 rounded-lg">
                                            <option value="">Selecciona café o postre...</option>
                                            @foreach($productos as $p)
                                                <option value="{{ $p->id }}">{{ $p->nombre }} (S/ {{ number_format($p->precio, 2) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <input type="number" :name="'items[' + index + '][cantidad]'" x-model="item.cantidad" min="1" value="1" required class="w-full px-2.5 py-1.5 text-xs bg-white border border-stone-200 rounded-lg" placeholder="Cant.">
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <input type="text" :name="'items[' + index + '][instrucciones]'" x-model="item.instrucciones" placeholder="Instrucción (Ej. Leche de avena, doble shot, caliente...)" class="flex-1 px-2.5 py-1 text-[11px] bg-white border border-stone-200 rounded-lg">
                                    <button 
                                        x-show="items.length > 1" 
                                        @click="items.splice(index, 1)" 
                                        type="button" 
                                        class="text-red-500 hover:text-red-700 text-xs px-2 py-1">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Botones -->
                <div class="pt-4 border-t border-stone-100 flex items-center justify-end space-x-3">
                    <button 
                        @click="modalNuevoPedido = false" 
                        type="button" 
                        class="px-4 py-2 text-sm text-stone-600 hover:bg-stone-100 rounded-xl transition">
                        Cancelar
                    </button>
                    <button 
                        type="submit" 
                        class="px-5 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-xs transition">
                        Mandar Comanda a la Barra ☕
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
