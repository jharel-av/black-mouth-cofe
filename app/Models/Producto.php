<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'disponible',
        'destacado',
    ];

    // Un producto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Un producto puede estar en muchos detalles de pedidos
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}
