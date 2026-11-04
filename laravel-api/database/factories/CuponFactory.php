<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CuponFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'codigo' => fake()->word(),
            'tipo' => fake()->word(),
            'valor' => fake()->randomFloat(2, 0, 999999.99),
            'caducidad' => fake()->dateTime(),
            'usos_maximos' => fake()->numberBetween(-10000, 10000),
            'activo' => fake()->boolean(),
        ];
    }
}
