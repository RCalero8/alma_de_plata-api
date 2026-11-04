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
        Schema::create('metodos_pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id');
            $table->enum('tipo', ["tarjeta","paypal","bizum","apple_pay","google_pay"]);
            $table->string('marca');
            $table->string('ultimos4', 4);
            $table->string('caducidad');
            $table->string('token_pasarela');
            $table->boolean('predeterminado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metodos_pagos');
    }
};
