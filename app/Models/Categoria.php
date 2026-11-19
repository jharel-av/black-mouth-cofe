<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'nombre',
        'icono',
    ];

    // Una categoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
