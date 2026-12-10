<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Usuario;
use App\Models\Titulo;
use App\Models\Habilidad;
use App\Models\Certificado;
use App\Models\Proyecto;
use App\Models\Red;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            UsuarioSeeder::class,
        ]);

        Usuario::factory(2)->create();
        Titulo::factory(10)->create();
        Habilidad::factory(10)->create();
        Certificado::factory(10)->create();
        Proyecto::factory(10)->create();
        Red::factory(10)->create();
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
