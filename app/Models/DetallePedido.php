<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'detalle_pedidos';

    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'instrucciones',
    ];

    // Pertenece a un pedido
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    // Pertenece a un producto
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
