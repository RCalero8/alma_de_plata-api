<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuiaMedidasFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'medida' => fake()->word(),
            'descripcion' => fake()->text(),
        ];
    }
}
