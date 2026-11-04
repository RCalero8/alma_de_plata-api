<?php

namespace Database\Factories;

use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnvioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'transportista' => fake()->word(),
            'numero_seguimiento' => fake()->word(),
            'seguro_valor' => fake()->randomFloat(2, 0, 999999.99),
            'fecha_envio' => fake()->dateTime(),
        ];
    }
}
