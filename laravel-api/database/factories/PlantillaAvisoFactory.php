<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PlantillaAvisoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'evento' => fake()->word(),
            'canal' => fake()->word(),
            'texto' => fake()->text(),
            'activa' => fake()->boolean(),
        ];
    }
}
