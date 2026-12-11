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
            'nombre' => config('Cristian'),
            'apellido' => config('Flores Castillo'),
            'email' => config('humbertflores57@gmail.com'),
            'username' => config('cristian') ?: Str::before($email, '@'),
            'password' => Hash::make($password),
            'fecha_nacimiento' => config('07/14/1995'),
            'telefono' => config('65633276'),
            'telefono2' => config('67120162'),
            'direccion' => config('El Alto, La Paz, Bolivia'),
            'perfil' => 'foto_cris.jpg',
            'portada' => 'bgg1.jpg',
            'presentacion' => 'Técnico superior en ingeniería de sistemas con conocimientos en desarrollo web, análisis y diseño de software, gestión de bases de datos y configuración de redes.',
            'descripcion' => 'Mi compromiso con la optimización del rendimiento y la accesibilidad. La importancia de crear sitios web que no solo sean rápidos y eficientes, sino también accesibles para todos los usuarios.',
            'rol_id' => $rolId,
        ]);

        $this->command?->info('Usuario administrador creado: '.$email);
    }
}
