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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id');
            $table->string('sku');
            $table->string('nombre');
            $table->text('descripcion');
            $table->string('material');
            $table->double('precio');
            $table->string('slug');
            $table->boolean('es_personalizado');
            $table->boolean('permite_grabado');
            $table->string('modelo_3d_url');
            $table->string('modelo_3d_nombre');
            $table->double('modelo_3d_tamano_mb');
            $table->boolean('validado_ar');
            $table->boolean('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
