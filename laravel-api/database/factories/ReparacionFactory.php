<?php

namespace Database\Factories;

use App\Models\PedidoItem;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReparacionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'numero' => fake()->word(),
            'usuario_id' => Usuario::factory(),
            'pedido_item_id' => PedidoItem::factory(),
            'tipo_problema' => fake()->word(),
            'descripcion' => fake()->text(),
            'estado' => fake()->randomElement(["recibida","en_revision","presupuestada","en_reparacion","completada","entregada"]),
            'coste_estimado' => fake()->randomFloat(2, 0, 999999.99),
            'notas_tecnicas' => fake()->text(),
            'fecha_presupuesto' => fake()->dateTime(),
            'fecha' => fake()->dateTime(),
        ];
    }
}
