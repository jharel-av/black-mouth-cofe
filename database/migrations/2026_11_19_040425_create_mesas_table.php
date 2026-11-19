<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();
            $table->integer('capacidad')->default(4);
            $table->string('ubicacion', 50)->default('Salón'); // Salón, Terraza, Barra
            $table->string('estado', 20)->default('libre'); // libre, ocupada
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};
