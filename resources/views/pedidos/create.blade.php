@extends('layouts.main')

@section('subtitulo', 'Nuevo Pedido / Comanda')

@section('boton-crear')
<a href="{{ route('pedidos.index') }}" class="bg-stone-600 text-white px-4 py-2 rounded hover:bg-stone-500 text-sm font-semibold">
    &larr; Regresar
</a>
@endsection

@section('contenido')
<div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm border border-stone-200 w-full max-w-2xl">
    <h2 class="text-lg font-bold text-stone-900 mb-4">Registrar Comanda en Barra</h2>

    <form action="{{ route('pedidos.store') }}" method="post" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col">
                <label class="text-sm font-semibold text-stone-700 mb-1">Nombre del Cliente</label>
                <input type="text" name="cliente" placeholder="Ej. Juan Pérez" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"/>
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-semibold text-stone-700 mb-1">Mesa</label>
                <select name="mesa_id" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                    <option value="">Para llevar (Sin mesa)</option>
                    @foreach($mesas as $mesa)
                        <option value="{{ $mesa->id }}">{{ $mesa->numero }} ({{ $mesa->ubicacion }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col">
                <label class="text-sm font-semibold text-stone-700 mb-1">Tipo de Pedido</label>
                <select name="tipo" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                    <option value="mesa">Consumo en Mesa</option>
                    <option value="para_llevar">Para Llevar (Takeaway)</option>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-semibold text-stone-700 mb-1">Método de Pago</label>
                <select name="metodo_pago" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                    <option value="yape">Yape / Plin</option>
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta (POS)</option>
                </select>
            </div>
        </div>

        <div
            class="pt-2"
            x-data="{
                productos: @json($productos),
                productoSeleccionado: '',
                productosSeleccionados: [],
                agregarProducto() {
                    if (!this.productoSeleccionado) return;
                    const prod = this.productos.find(p => p.id == this.productoSeleccionado);
                    if (!prod) return;
                    const existente = this.productosSeleccionados.find(i => i.producto_id == prod.id);
                    if (existente) {
                        existente.cantidad++;
                    } else {
                        this.productosSeleccionados.push({
                            producto_id: prod.id,
                            nombre: prod.nombre,
                            precio: prod.precio,
                            cantidad: 1,
                            instrucciones: ''
                        });
                    }
                    this.productoSeleccionado = '';
                },
                quitarProducto(index) {
                    this.productosSeleccionados.splice(index, 1);
                },
                get total() {
                    return this.productosSeleccionados.reduce((sum, item) => sum + (Number(item.precio) * Number(item.cantidad || 0)), 0);
                }
            }">
            <label class="text-sm font-bold text-stone-900 block mb-2">Seleccionar Productos y Cafés:</label>

            <div class="flex flex-col sm:flex-row gap-2 mb-3">
                <select x-model="productoSeleccionado" class="flex-1 border border-gray-300 rounded px-3 py-1.5 text-sm">
                    <option value="">-- Seleccione un producto --</option>
                    @foreach($productos as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->nombre }} — S/ {{ number_format($prod->precio, 2) }}</option>
                    @endforeach
                </select>
                <button
                    type="button"
                    @click="agregarProducto()"
                    class="w-full sm:w-auto bg-amber-600 text-white px-4 py-1.5 rounded hover:bg-amber-700 text-sm font-semibold cursor-pointer inline-flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-plus"></i> Agregar
                </button>
            </div>

            <div class="space-y-2 border border-stone-200 p-3 rounded-lg bg-stone-50">
                <template x-if="productosSeleccionados.length === 0">
                    <p class="text-xs text-stone-500 text-center py-2">No hay productos agregados al pedido.</p>
                </template>

                <template x-for="(item, index) in productosSeleccionados" :key="item.producto_id">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm py-2 border-b border-stone-200 last:border-b-0">
                        <div class="flex-1">
                            <span class="font-semibold text-stone-800" x-text="item.nombre"></span>
                            <span class="text-xs text-stone-500 font-mono"> — S/ <span x-text="Number(item.precio).toFixed(2)"></span></span>
                        </div>
                        <input type="hidden" :name="'productos[' + index + '][producto_id]'" :value="item.producto_id">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <input type="number" :name="'productos[' + index + '][cantidad]'" x-model="item.cantidad" min="1" class="w-20 shrink-0 border border-gray-300 rounded px-2 py-1 text-xs text-center"/>
                            <input type="text" :name="'productos[' + index + '][instrucciones]'" x-model="item.instrucciones" placeholder="Nota (ej. sin azúcar)" class="flex-1 sm:w-44 border border-gray-300 rounded px-2 py-1 text-xs"/>
                            <button type="button" @click="quitarProducto(index)" class="bg-red-500 hover:bg-red-600 text-white rounded px-2.5 py-1 text-xs cursor-pointer" title="Quitar producto">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </template>

                <div class="pt-2 border-t border-stone-200 flex justify-end text-sm font-bold text-stone-900" x-show="productosSeleccionados.length > 0">
                    Total: S/ <span class="ml-1" x-text="total.toFixed(2)"></span>
                </div>
            </div>
        </div>

        <div class="flex flex-col">
            <label class="text-sm font-semibold text-stone-700 mb-1">Notas Generales de la Comanda</label>
            <textarea name="notas" rows="2" placeholder="Observaciones adicionales..." class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm"></textarea>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full sm:w-auto bg-blue-700 text-white px-5 py-2 rounded hover:bg-blue-600 text-sm font-bold">
                Guardar y Enviar a Barra
            </button>
        </div>
    </form>
</div>
@endsection
