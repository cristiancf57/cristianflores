<?php

namespace Database\Seeders;

use App\Models\Servicio;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ServicioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuario = Usuario::query()->orderBy('id')->first();

        if (! $usuario) {
            return;
        }

        $servicios = [
            [
                'titulo' => 'Desarrollo Web',
                'descripcion' => 'Diseño y desarrollo de sitios y sistemas web modernos, responsivos y optimizados. Trabajo con tecnologías como HTML, CSS, JavaScript, PHP y Laravel para crear soluciones adaptadas a cada cliente.',
                'icono' => 'bi bi-code-slash',
                'portada' => 'desarrollo-web.jpg',
                'orden' => 1,
            ],
            [
                'titulo' => 'Servicio de Internet',
                'descripcion' => 'Instalación, configuración y soporte de conexiones de internet para hogares y empresas, mejorando la cobertura, estabilidad y rendimiento de la red.',
                'icono' => 'bi bi-wifi',
                'portada' => 'servicio-internet.jpg',
                'orden' => 2,
            ],
            [
                'titulo' => 'Servicio Técnico',
                'descripcion' => 'Mantenimiento preventivo y correctivo de computadoras, instalación de software, diagnóstico de fallas y optimización de equipos.',
                'icono' => 'bi bi-tools',
                'portada' => 'servicio-tecnico.jpg',
                'orden' => 3,
            ],
            [
                'titulo' => 'Administración de Redes',
                'descripcion' => 'Diseño, configuración y administración de redes LAN y WLAN. Configuración de routers, switches y puntos de acceso según las necesidades de cada empresa.',
                'icono' => 'bi bi-router',
                'portada' => 'administracion-redes.jpg',
                'orden' => 4,
            ],
            [
                'titulo' => 'Administración de Servidores',
                'descripcion' => 'Instalación, configuración, monitoreo y mantenimiento de servidores. Implementación de servicios, copias de seguridad y buenas prácticas de seguridad.',
                'icono' => 'bi bi-server',
                'portada' => 'administracion-servidores.jpg',
                'orden' => 5,
            ],
        ];

        foreach ($servicios as $datos) {
            $portada = $datos['portada'];
            unset($datos['portada']);

            $servicio = Servicio::firstOrNew([
                'usuario_id' => $usuario->id,
                'titulo' => $datos['titulo'],
            ]);

            $servicio->fill($datos + ['estado' => 'activo']);

            if (! $servicio->imagen && File::exists(public_path('assets/img/servicios/'.$portada))) {
                $servicio->imagen = $portada;
            }

            $servicio->save();
        }

        $this->crearEnlacesDeEjemplo($usuario);
    }

    /**
     * Crea enlaces de ejemplo con vista previa para el servicio de Desarrollo Web.
     */
    private function crearEnlacesDeEjemplo(Usuario $usuario): void
    {
        $desarrollo = Servicio::where('usuario_id', $usuario->id)
            ->where('titulo', 'Desarrollo Web')
            ->first();

        if (! $desarrollo || $desarrollo->enlaces()->exists()) {
            return;
        }

        $enlaces = [
            [
                'titulo' => 'Sistema de control de asistencia',
                'url' => 'https://www.w3schools.com/sql/default.asp',
                'descripcion' => 'Sistema web para registrar y controlar la asistencia del personal.',
                'imagen' => 'proyecto-14-sistema-de-control-de-asistemcia-1788496303.png',
            ],
            [
                'titulo' => 'Sistema de control de salarios',
                'url' => 'https://www.w3schools.com/sql/default.asp',
                'descripcion' => 'Sistema web para la gestión y cálculo de salarios.',
                'imagen' => 'proyecto-13-sistema-de-control-de-salarios-1788413968.png',
            ],
        ];

        foreach ($enlaces as $indice => $enlace) {
            $rutaImagen = public_path('assets/img/servicios/enlaces/'.$enlace['imagen']);

            $desarrollo->enlaces()->create([
                'titulo' => $enlace['titulo'],
                'url' => $enlace['url'],
                'descripcion' => $enlace['descripcion'],
                'imagen' => File::exists($rutaImagen) ? $enlace['imagen'] : null,
                'orden' => $indice,
            ]);
        }
    }
}
