<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'numero',
        'capacidad',
        'ubicacion',
        'estado',
    ];

    // Una mesa tiene muchos pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
