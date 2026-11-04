<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'rol' => fake()->randomElement(["Cliente","Administrador"]),
            'nombre_completo' => fake()->word(),
            'email' => fake()->safeEmail(),
            'password_hash' => fake()->word(),
            'tlf' => fake()->word(),
            'avatar_url' => fake()->word(),
            'proveedor_auth' => fake()->word(),
            'acepta_terminos' => fake()->boolean(),
            'f_registro' => fake()->dateTime(),
            'eliminado_en' => fake()->dateTime(),
            'activo' => fake()->boolean(),
        ];
    }
}
