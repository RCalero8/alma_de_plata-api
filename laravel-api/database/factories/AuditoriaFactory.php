<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditoriaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'accion' => fake()->word(),
            'tabla' => fake()->word(),
            'registro_id' => fake()->numberBetween(-10000, 10000),
            'fecha' => fake()->dateTime(),
        ];
    }
}
