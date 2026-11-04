<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'sku' => fake()->word(),
            'nombre' => fake()->word(),
            'descripcion' => fake()->text(),
            'material' => fake()->word(),
            'precio' => fake()->randomFloat(0, 0, 9999999999.),
            'slug' => fake()->slug(),
            'es_personalizado' => fake()->boolean(),
            'permite_grabado' => fake()->boolean(),
            'modelo_3d_url' => fake()->word(),
            'modelo_3d_nombre' => fake()->word(),
            'modelo_3d_tamano_mb' => fake()->randomFloat(0, 0, 9999999999.),
            'validado_ar' => fake()->boolean(),
            'activo' => fake()->boolean(),
        ];
    }
}
