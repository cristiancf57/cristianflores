<?php

namespace Tests\Feature;

use App\Models\Servicio;
use App\Models\Usuario;
use Database\Seeders\RolesSeeder;
use Database\Seeders\ServicioSeeder;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServicioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolesSeeder::class,
            UsuarioSeeder::class,
            ServicioSeeder::class,
        ]);
    }

    public function test_el_portafolio_muestra_los_servicios_publicados(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Desarrollo Web')
            ->assertSee('Administración de Servidores');
    }

    public function test_el_detalle_del_servicio_muestra_enlaces_y_vista_previa(): void
    {
        $servicio = Servicio::where('titulo', 'Desarrollo Web')->firstOrFail();

        $servicio->enlaces()->create([
            'titulo' => 'Proyecto de prueba',
            'url' => 'https://example.com',
            'descripcion' => 'Demostración del servicio',
            'orden' => 0,
        ]);

        $this->get(route('servicios.show', $servicio->id))
            ->assertOk()
            ->assertSee('Enlaces y proyectos')
            ->assertSee('Proyecto de prueba')
            ->assertSee('https://example.com');
    }

    public function test_el_panel_de_servicios_requiere_autenticacion(): void
    {
        $this->get('/servicios')->assertRedirect('/admin');
        $this->get('/admin/dashboard')->assertRedirect('/admin');
    }

    public function test_los_formularios_de_servicios_se_renderizan(): void
    {
        $usuario = Usuario::firstOrFail();
        $servicio = Servicio::where('usuario_id', $usuario->id)->firstOrFail();

        $this->actingAs($usuario)
            ->get('/servicios/create')
            ->assertOk()
            ->assertSee('Nuevo Servicio');

        $this->actingAs($usuario)
            ->get(route('servicios.edit', $servicio->id))
            ->assertOk()
            ->assertSee('Editar Servicio')
            ->assertSee('Enlaces del servicio');
    }

    public function test_un_usuario_autenticado_puede_registrar_un_servicio_con_enlaces(): void
    {
        $usuario = Usuario::firstOrFail();

        $response = $this->actingAs($usuario)->post('/servicios', [
            'titulo' => 'Servicio de prueba',
            'descripcion' => 'Descripción del servicio de prueba',
            'icono' => 'bi bi-tools',
            'estado' => 'activo',
            'orden' => 10,
            'enlaces' => [
                [
                    'titulo' => 'Enlace de prueba',
                    'url' => 'https://example.com/demo',
                    'descripcion' => 'Enlace de demostración',
                ],
            ],
        ]);

        $response->assertRedirect(route('servicios.index'));

        $this->assertDatabaseHas('servicios', [
            'titulo' => 'Servicio de prueba',
            'usuario_id' => $usuario->id,
        ]);

        $this->assertDatabaseHas('servicio_enlaces', [
            'titulo' => 'Enlace de prueba',
            'url' => 'https://example.com/demo',
        ]);
    }

    public function test_se_pueden_subir_las_imagenes_del_servicio_y_de_sus_enlaces(): void
    {
        $usuario = Usuario::firstOrFail();

        $response = $this->actingAs($usuario)->post('/servicios', [
            'titulo' => 'Servicio con imágenes',
            'descripcion' => 'Servicio de prueba con archivos',
            'icono' => 'bi bi-code-slash',
            'estado' => 'activo',
            'orden' => 99,
            'imagen' => UploadedFile::fake()->image('portada.jpg', 800, 450),
            'enlaces' => [
                [
                    'titulo' => 'Enlace con imagen',
                    'url' => 'https://example.com/imagen',
                    'descripcion' => 'Enlace de demostración',
                    'imagen' => UploadedFile::fake()->image('enlace.jpg', 640, 360),
                ],
            ],
        ]);

        $response->assertRedirect(route('servicios.index'));

        $servicio = Servicio::where('titulo', 'Servicio con imágenes')->firstOrFail();
        $enlace = $servicio->enlaces()->firstOrFail();

        $this->assertNotNull($servicio->imagen);
        $this->assertNotNull($enlace->imagen);
        Storage::disk('public')->assertExists('servicios/'.$servicio->imagen);
        Storage::disk('public')->assertExists('servicios/enlaces/'.$enlace->imagen);

        Storage::disk('public')->delete('servicios/'.$servicio->imagen);
        Storage::disk('public')->delete('servicios/enlaces/'.$enlace->imagen);
    }
}
