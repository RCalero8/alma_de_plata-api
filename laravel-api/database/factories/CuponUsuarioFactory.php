<?php

namespace Database\Factories;

use App\Models\Cupon;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class CuponUsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'cupon_id' => Cupon::factory(),
            'usuario_id' => Usuario::factory(),
            'usado' => fake()->boolean(),
        ];
    }
}
