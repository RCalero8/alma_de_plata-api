<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TiendaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'direccion' => fake()->word(),
            'codigo_postal' => fake()->word(),
            'ciudad' => fake()->word(),
            'telefono' => fake()->word(),
            'horario_recogida' => fake()->word(),
            'latitud' => fake()->randomFloat(7, 0, 999.9999999),
            'longitud' => fake()->randomFloat(7, 0, 999.9999999),
        ];
    }
}
