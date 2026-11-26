<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use Exception;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['mesa', 'detalles.producto'])->orderBy('created_at', 'desc')->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $mesas = Mesa::get();
        $productos = Producto::where('disponible', true)->get();

        return view('pedidos.create', compact('mesas', 'productos'));
    }

    public function store(Request $request)
    {
        try {
            $pedido = new Pedido;
            $pedido->mesa_id = $request->mesa_id ?: null;
            $pedido->cliente = $request->cliente ?: 'Cliente';
            $pedido->tipo = $request->tipo ?: 'mesa';
            $pedido->metodo_pago = $request->metodo_pago ?: 'efectivo';
            $pedido->notas = $request->notas;
            $pedido->estado = 'pendiente';
            $pedido->total = 0;
            $pedido->save();

            $total = 0;
            if ($request->has('productos')) {
                foreach ($request->productos as $item) {
                    if (! empty($item['producto_id']) && ! empty($item['cantidad'])) {
                        $producto = Producto::find($item['producto_id']);
                        if ($producto) {
                            $subtotal = $producto->precio * $item['cantidad'];
                            $total += $subtotal;

                            $detalle = new DetallePedido;
                            $detalle->pedido_id = $pedido->id;
                            $detalle->producto_id = $producto->id;
                            $detalle->cantidad = $item['cantidad'];
                            $detalle->precio_unitario = $producto->precio;
                            $detalle->subtotal = $subtotal;
                            $detalle->instrucciones = $item['instrucciones'] ?? null;
                            $detalle->save();
                        }
                    }
                }
            }

            $pedido->total = $total;
            $pedido->save();

            if ($pedido->mesa_id) {
                $mesa = Mesa::find($pedido->mesa_id);
                if ($mesa) {
                    $mesa->estado = 'ocupada';
                    $mesa->save();
                }
            }

            return redirect()->route('pedidos.index')->with('correcto', 'Pedido registrado correctamente');
        } catch (Exception $e) {
            return redirect()->route('pedidos.index')->with('error', 'Error al registrar el pedido');
        }
    }

    public function destroy($id)
    {
        $pedido = Pedido::find($id);
        if ($pedido) {
            if ($pedido->mesa_id) {
                $mesa = Mesa::find($pedido->mesa_id);
                if ($mesa) {
                    $mesa->estado = 'libre';
                    $mesa->save();
                }
            }
            $pedido->delete();
        }

        return redirect()->route('pedidos.index')->with('correcto', 'Pedido eliminado correctamente');
    }
}
