<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesa_id')->nullable()->constrained('mesas')->nullOnDelete();
            $table->string('cliente')->default('Cliente en Mesa');
            $table->string('tipo', 30)->default('mesa'); // mesa, para_llevar
            $table->string('metodo_pago', 30)->default('yape'); // efectivo, yape, plin, tarjeta
            $table->decimal('total', 8, 2)->default(0);
            $table->string('estado', 30)->default('pendiente'); // pendiente, en_preparacion, entregado, pagado, cancelado
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
