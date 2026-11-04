<?php

namespace Database\Factories;

use App\Models\Conversacion;
use Illuminate\Database\Eloquent\Factories\Factory;

class MensajeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'conversacion_id' => Conversacion::factory(),
            'emisor' => fake()->word(),
            'tipo' => fake()->randomElement(["texto","imagen","sistema"]),
            'texto' => fake()->text(),
            'imagen_url' => fake()->word(),
            'fecha' => fake()->dateTime(),
            'leido' => fake()->boolean(),
        ];
    }
}
