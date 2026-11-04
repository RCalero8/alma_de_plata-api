<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\Personalizacion;
use App\Models\Producto;
use App\Models\ProductoVariante;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoItemFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'producto_id' => Producto::factory(),
            'variante_id' => ProductoVariante::factory(),
            'personalizacion_id' => Personalizacion::factory(),
            'cantidad' => fake()->numberBetween(-10000, 10000),
            'precio' => fake()->randomFloat(2, 0, 999999.99),
        ];
    }
}
