<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class MetodosPagoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'tipo' => fake()->randomElement(["tarjeta","paypal","bizum","apple_pay","google_pay"]),
            'marca' => fake()->word(),
            'ultimos4' => fake()->regexify('[A-Za-z0-9]{4}'),
            'caducidad' => fake()->word(),
            'token_pasarela' => fake()->word(),
            'predeterminado' => fake()->boolean(),
        ];
    }
}
