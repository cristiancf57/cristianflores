<?php

namespace Database\Factories;

use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proyecto>
 */
class ProyectoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(),
            'funcion' => fake()->sentence(),
            'fecha_inicio' => fake()->date(),
            'fecha_fin' => fake()->date(),
            'imagen' => 'default.jpg',
            'descripcion' => fake()->paragraph(),
            'usuario_id' => 1,
        ];
    }
}
