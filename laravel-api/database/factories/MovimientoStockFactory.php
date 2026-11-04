<?php

namespace Database\Factories;

use App\Models\ProductoVariante;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class MovimientoStockFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'variante_id' => ProductoVariante::factory(),
            'usuario_id' => Usuario::factory(),
            'cantidad' => fake()->numberBetween(-10000, 10000),
            'motivo' => fake()->word(),
            'fecha' => fake()->dateTime(),
        ];
    }
}
