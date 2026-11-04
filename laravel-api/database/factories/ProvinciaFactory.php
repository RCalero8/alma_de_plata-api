<?php

namespace Database\Factories;

use App\Models\ComunidadAutonoma;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProvinciaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'comunidad_autonoma_id' => ComunidadAutonoma::factory(),
        ];
    }
}
