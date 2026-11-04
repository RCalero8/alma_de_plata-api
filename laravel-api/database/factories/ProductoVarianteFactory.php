<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoVarianteFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'tipo' => fake()->randomElement(["talla_anillo","longitud_cm"]),
            'valor' => fake()->word(),
            'stock' => fake()->numberBetween(-10000, 10000),
            'sku' => fake()->word(),
        ];
    }
}
