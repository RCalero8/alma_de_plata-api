<?php

namespace Database\Factories;

use App\Models\Piedra;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoPiedraFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'piedra_id' => Piedra::factory(),
            'sobreprecio' => fake()->randomFloat(2, 0, 999999.99),
        ];
    }
}
