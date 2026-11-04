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
        Schema::create('reparacions', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->foreignId('usuario_id');
            $table->foreignId('pedido_item_id')->nullable();
            $table->string('tipo_problema');
            $table->text('descripcion');
            $table->enum('estado', ["recibida","en_revision","presupuestada","en_reparacion","completada","entregada"]);
            $table->decimal('coste_estimado', 8, 2);
            $table->text('notas_tecnicas')->nullable();
            $table->timestamp('fecha_presupuesto')->nullable();
            $table->timestamp('fecha');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparacions');
    }
};
