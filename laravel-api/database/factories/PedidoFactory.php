<?php

namespace Database\Factories;

use App\Models\Cupon;
use App\Models\Tienda;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'numero' => fake()->word(),
            'usuario_id' => Usuario::factory(),
            'creado_por_id' => Usuario::factory(),
            'cupon_id' => Cupon::factory(),
            'tienda_recogida_id' => Tienda::factory(),
            'canal' => fake()->randomElement(["web","tienda","app"]),
            'envio_destinatario' => fake()->word(),
            'envio_calle' => fake()->word(),
            'envio_cp' => fake()->regexify('[A-Za-z0-9]{5}'),
            'envio_ciudad' => fake()->word(),
            'envio_provincia' => fake()->word(),
            'subtotal' => fake()->randomFloat(2, 0, 999999.99),
            'envio' => fake()->randomFloat(2, 0, 999999.99),
            'descuento' => fake()->randomFloat(2, 0, 999999.99),
            'total' => fake()->randomFloat(2, 0, 999999.99),
            'estado' => fake()->randomElement(["pendiente","pagado","enviado","entregado","cancelado"]),
            'entrega_estimada' => fake()->dateTime(),
            'fecha' => fake()->dateTime(),
        ];
    }
}
