<?php

namespace Database\Factories;

use App\Models\Reparacion;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConversacionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'reparacion_id' => Reparacion::factory(),
            'estado' => fake()->word(),
        ];
    }
}
