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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->enum('rol', ["Cliente","Administrador"]);
            $table->string('nombre_completo');
            $table->string('email');
            $table->string('password_hash');
            $table->string('tlf');
            $table->string('avatar_url');
            $table->string('proveedor_auth');
            $table->boolean('acepta_terminos');
            $table->timestamp('f_registro');
            $table->timestamp('eliminado_en')->nullable();
            $table->boolean('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
