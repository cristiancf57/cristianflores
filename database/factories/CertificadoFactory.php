<?php

namespace Database\Factories;

use App\Models\Certificado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certificado>
 */
class CertificadoFactory extends Factory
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
            'institucion' => fake()->company(),
            'fecha' => fake()->date(),
            'estado' => fake()->randomElement(['actual', 'pasado']),
            'usuario_id' => 1,
        ];
    }
}
