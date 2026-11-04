<?php

namespace Database\Factories;

use App\Models\MetodosPago;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'metodo_pago_id' => MetodosPago::factory(),
            'metodo' => fake()->word(),
            'referencia_pasarela' => fake()->word(),
            'estado' => fake()->word(),
        ];
    }
}
