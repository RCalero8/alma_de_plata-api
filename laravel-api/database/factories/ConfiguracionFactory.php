<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ConfiguracionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'clave' => fake()->word(),
            'grupo' => fake()->word(),
            'valor' => fake()->text(),
        ];
    }
}
