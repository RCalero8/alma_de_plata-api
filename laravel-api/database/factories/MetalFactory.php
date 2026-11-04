<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MetalFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->word(),
            'color_hex' => fake()->word(),
            'textura_url' => fake()->word(),
        ];
    }
}
