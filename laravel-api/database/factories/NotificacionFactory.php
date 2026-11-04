<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificacionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'tipo' => fake()->word(),
            'texto' => fake()->text(),
            'leida' => fake()->boolean(),
            'fecha' => fake()->dateTime(),
        ];
    }
}
