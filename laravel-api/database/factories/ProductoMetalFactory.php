<?php

namespace Database\Factories;

use App\Models\Metal;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoMetalFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'metal_id' => Metal::factory(),
        ];
    }
}
