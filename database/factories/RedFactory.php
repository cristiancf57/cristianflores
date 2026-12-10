<?php

namespace Database\Factories;

use App\Models\Red;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Red>
 */
class RedFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'plataforma' => fake()->word(),
            'url' => fake()->url(),
            'usuario_id' => 1, 
        ];
    }
}
