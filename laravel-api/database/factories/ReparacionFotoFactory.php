<?php

namespace Database\Factories;

use App\Models\Reparacion;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReparacionFotoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'reparacion_id' => Reparacion::factory(),
            'url' => fake()->url(),
        ];
    }
}
