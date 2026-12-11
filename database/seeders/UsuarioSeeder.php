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
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $email || ! $password) {
            $this->command?->warn(
                'ADMIN_EMAIL y ADMIN_PASSWORD no están definidos. No se creó el usuario administrador.'
            );

            return;
        }

        if (Usuario::where('email', $email)->exists()) {
            $this->command?->info('El usuario administrador ya existe: '.$email);

            return;
        }

        $rolId = Rol::where('abreviatura', 'admin')->value('id') ?? Rol::query()->value('id');

        if (! $rolId) {
            $this->command?->warn('No hay roles registrados. Ejecuta RolesSeeder antes de UsuarioSeeder.');

            return;
        }

        Usuario::create([
            'nombre' => config('admin.nombre'),
            'apellido' => config('admin.apellido'),
            'email' => $email,
            'username' => config('admin.username') ?: Str::before($email, '@'),
            'password' => Hash::make($password),
            'fecha_nacimiento' => config('admin.fecha_nacimiento'),
            'telefono' => config('admin.telefono'),
            'telefono2' => config('admin.telefono2'),
            'direccion' => config('admin.direccion'),
            'perfil' => 'foto_cris.jpg',
            'portada' => 'bgg1.jpg',
            'presentacion' => 'Técnico superior en ingeniería de sistemas con conocimientos en desarrollador web en tecnologías como HTML, CSS y JavaScript, análisis y diseño de software, gestión de bases de datos, configuración de redes y otros.',
            'descripcion' => 'Mi compromiso con la optimización del rendimiento y la accesibilidad. La importancia de crear sitios web que no solo sean rápidos y eficientes, sino también accesibles para todos los usuarios, independientemente de sus capacidades. Este enfoque inclusivo asegura que sus proyectos cumplan con los estándares modernos de accesibilidad web, beneficiando a una audiencia más amplia.',
            'rol_id' => $rolId,
        ]);

        $this->command?->info('Usuario administrador creado: '.$email);
    }
}
