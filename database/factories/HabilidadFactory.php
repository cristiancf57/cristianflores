<?php

namespace Database\Factories;

use App\Models\Habilidad;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habilidad>
 */
class HabilidadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lenguaje' => fake()->word(),
            'porcentaje' => fake()->numberBetween(0, 100),
            'usuario_id' => 1,
        ];
    }
}
