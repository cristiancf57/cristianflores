<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rol;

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
        foreach ($roles as $role) {
            Rol::create($role);
        }
    }
}
