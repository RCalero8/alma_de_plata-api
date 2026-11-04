<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->foreignId('usuario_id');
            $table->foreignId('creado_por_id')->nullable();
            $table->foreignId('cupon_id')->nullable();
            $table->foreignId('tienda_recogida_id')->nullable();
            $table->enum('canal', ["web","tienda","app"]);
            $table->string('envio_destinatario');
            $table->string('envio_calle');
            $table->string('envio_cp', 5);
            $table->string('envio_ciudad');
            $table->string('envio_provincia');
            $table->decimal('subtotal', 8, 2);
            $table->decimal('envio', 8, 2);
            $table->decimal('descuento', 8, 2);
            $table->decimal('total', 8, 2);
            $table->enum('estado', ["pendiente","pagado","enviado","entregado","cancelado"]);
            $table->timestamp('entrega_estimada')->nullable();
            $table->timestamp('fecha');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
