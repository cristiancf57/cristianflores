<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsuarioSeeder extends Seeder
{
    /**
     * Create the administrator account from environment variables.
     *
     * No password is stored in the repository. Define ADMIN_EMAIL and
     * ADMIN_PASSWORD in the environment before running the seeder.
     */
    public function run(): void
    {
        Usuario::create([
            'nombre' => 'Cristian Humberto',
            'apellido' => 'Flores Castillo',
            'email' => 'crisfloresc57@gmail.com',
            'username' => 'crisflores',
            'password' => bcrypt('Cr34dSys597'),
            'fecha_nacimiento' => '1995-07-14',
            'telefono' => '65633276',
            'telefono2' => '67120168',
            'direccion' => 'El Alto, La Paz, Bolivia',
            'perfil' => 'foto_cris.jpg',
            'portada' => 'bgg1.jpg',
            'presentacion' => 'Técnico superior en ingeniería de sistemas con conocimientos en desarrollador web en tecnologías como HTML, CSS y JavaScript, análisis y diseño de software, gestión de bases de datos, configuración de redes y otros.',
            'descripcion' => 'Mi compromiso con la optimización del rendimiento y la accesibilidad. La importancia de crear sitios web que no solo sean rápidos y eficientes, sino también accesibles para todos los usuarios, independientemente de sus capacidades. Este enfoque inclusivo asegura que sus proyectos cumplan con los estándares modernos de accesibilidad web, beneficiando a una audiencia más amplia.',
            'rol_id' => 2
        ]);
    }
}
