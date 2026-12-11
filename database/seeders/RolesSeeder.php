<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['abreviatura' => 'user', 'cargo' => 'Usuario', 'estado' => 'activo'],
            ['abreviatura' => 'admin', 'cargo' => 'Administrador', 'estado' => 'activo'],
            ['abreviatura' => 'editor', 'cargo' => 'Editor', 'estado' => 'activo'],
        ];

        foreach ($roles as $rol) {
            Rol::updateOrCreate(
                ['abreviatura' => $rol['abreviatura']],
                $rol
            );
        }
    }
}
