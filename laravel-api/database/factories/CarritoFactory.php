<?php

namespace Database\Factories;

use App\Models\Cupon;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarritoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'cupon_id' => Cupon::factory(),
        ];
    }
}
