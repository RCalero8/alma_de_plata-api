<?php

namespace Database\Factories;

use App\Models\Metal;
use App\Models\Piedra;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonalizacionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'producto_id' => Producto::factory(),
            'metal_id' => Metal::factory(),
            'piedra_id' => Piedra::factory(),
            'texto_grabado' => fake()->regexify('[A-Za-z0-9]{12}'),
            'precio_estimado' => fake()->randomFloat(2, 0, 999999.99),
        ];
    }
}
