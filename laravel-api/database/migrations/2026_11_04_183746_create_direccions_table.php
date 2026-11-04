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
        Schema::create('direccions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ciudad_id');
            $table->foreignId('usuario_id');
            $table->string('etiqueta');
            $table->string('destinatario');
            $table->string('calle');
            $table->string('n_piso');
            $table->string('cp', 5);
            $table->string('tlf', 9);
            $table->boolean('predeterminado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direccions');
    }
};
