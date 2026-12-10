<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'username' => fake()->unique()->userName(),
            'password' => bcrypt('password'),
            'fecha_nacimiento' => fake()->date(),
            'telefono' => fake()->phoneNumber(),
            'telefono2' => fake()->phoneNumber(),
            'direccion' => fake()->address(),
            'perfil' => 'default.jpg',
            'portada' => 'default.jpg',
            'presentacion' => fake()->paragraph(),
            'descripcion' => fake()->text(),
            'rol_id' => 1,
        ];
    }
}
