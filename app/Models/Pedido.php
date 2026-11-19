<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'mesa_id',
        'cliente',
        'tipo',
        'metodo_pago',
        'total',
        'estado',
        'notas',
    ];

    // Un pedido pertenece a una mesa (opcional)
    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    // Un pedido tiene muchos detalles de productos
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}
