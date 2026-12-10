<?php

namespace Database\Factories;

use App\Models\Titulo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Titulo>
 */
class TituloFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'abreviatura' => fake()->lexify('????'),
            'titulo' => fake()->sentence(),
            'estado' => fake()->randomElement(['actual', 'pasado']),
            'nivel' => fake()->word(),
            'institucion' => fake()->company(),
            'usuario_id' => 1, 
        ];
    }
}
