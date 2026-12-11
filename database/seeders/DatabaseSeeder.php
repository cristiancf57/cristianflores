<?php

namespace Database\Seeders;

use App\Models\Certificado;
use App\Models\Habilidad;
use App\Models\Proyecto;
use App\Models\Red;
use App\Models\Titulo;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            UsuarioSeeder::class,
            ServicioSeeder::class,
        ]);

        // Los datos de demostración solo se generan en desarrollo y pruebas.
        if (app()->environment('local', 'testing')) {
            Usuario::factory(2)->create();
            Titulo::factory(10)->create();
            Habilidad::factory(10)->create();
            Certificado::factory(10)->create();
            Proyecto::factory(10)->create();
            Red::factory(10)->create();
        }
    }
}
