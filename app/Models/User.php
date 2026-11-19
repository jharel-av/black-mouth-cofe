<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    // Campos que se ocultan al convertir el modelo a arreglo o JSON (por seguridad)
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
