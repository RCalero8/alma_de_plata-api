<?php

namespace Database\Factories;

use App\Models\Ciudad;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class DireccionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'ciudad_id' => Ciudad::factory(),
            'usuario_id' => Usuario::factory(),
            'etiqueta' => fake()->word(),
            'destinatario' => fake()->word(),
            'calle' => fake()->word(),
            'n_piso' => fake()->word(),
            'cp' => fake()->regexify('[A-Za-z0-9]{5}'),
            'tlf' => fake()->regexify('[A-Za-z0-9]{9}'),
            'predeterminado' => fake()->boolean(),
        ];
    }
}
