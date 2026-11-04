<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class TallasUsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'tipo' => fake()->randomElement(["talla_anillo","longitud_cm"]),
            'valor' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
