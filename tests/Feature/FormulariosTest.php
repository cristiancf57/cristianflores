<?php

namespace Tests\Feature;

use App\Models\Certificado;
use App\Models\MensajeContacto;
use App\Models\Servicio;
use App\Models\Usuario;
use Database\Seeders\RolesSeeder;
use Database\Seeders\ServicioSeeder;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormulariosTest extends TestCase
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

    public function test_el_login_administrativo_permite_recordar_la_sesion(): void
    {
        $usuario = Usuario::firstOrFail();

        $response = $this->post('/admin', [
            'email' => $usuario->email,
            'password' => 'password-seguro-de-pruebas',
            'remember' => 'on',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($usuario);
        $this->assertNotNull($usuario->fresh()->remember_token);
    }

    public function test_el_formulario_de_contacto_guarda_el_mensaje(): void
    {
        $response = $this->post('/contacto', [
            'nombre' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
            'asunto' => 'Consulta sobre Desarrollo Web',
            'mensaje' => 'Hola, quisiera información sobre el servicio de desarrollo web.',
        ]);

        $response->assertRedirect(route('usuarios.index').'#contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('mensajes_contacto', [
            'nombre' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
            'asunto' => 'Consulta sobre Desarrollo Web',
            'leido' => false,
        ]);
    }

    public function test_el_formulario_de_contacto_valida_los_datos(): void
    {
        $response = $this->post('/contacto', [
            'nombre' => '',
            'email' => 'no-es-un-email',
            'asunto' => '',
            'mensaje' => 'corto',
        ]);

        $response->assertSessionHasErrors(['nombre', 'email', 'asunto', 'mensaje']);
        $this->assertDatabaseCount('mensajes_contacto', 0);
    }

    public function test_la_bandeja_de_mensajes_requiere_autenticacion_y_muestra_los_mensajes(): void
    {
        MensajeContacto::create([
            'nombre' => 'Cliente',
            'email' => 'cliente@example.com',
            'asunto' => 'Consulta',
            'mensaje' => 'Mensaje de prueba con suficientes caracteres.',
        ]);

        $this->get('/admin/mensajes')->assertRedirect('/admin');

        $usuario = Usuario::firstOrFail();

        $this->actingAs($usuario)
            ->get('/admin/mensajes')
            ->assertOk()
            ->assertSee('Consulta')
            ->assertSee('cliente@example.com');
    }

    public function test_un_mensaje_puede_marcarse_como_leido_y_eliminarse(): void
    {
        $mensaje = MensajeContacto::create([
            'nombre' => 'Cliente',
            'email' => 'cliente@example.com',
            'asunto' => 'Consulta',
            'mensaje' => 'Mensaje de prueba con suficientes caracteres.',
        ]);

        $usuario = Usuario::firstOrFail();

        $this->actingAs($usuario)
            ->patch(route('admin.mensajes.leido', $mensaje->id))
            ->assertRedirect(route('admin.mensajes.index'));

        $this->assertTrue($mensaje->fresh()->leido);

        $this->actingAs($usuario)
            ->delete(route('admin.mensajes.destroy', $mensaje->id))
            ->assertRedirect(route('admin.mensajes.index'));

        $this->assertDatabaseMissing('mensajes_contacto', ['id' => $mensaje->id]);
    }

    public function test_el_formulario_de_proyectos_muestra_errores_de_validacion(): void
    {
        $usuario = Usuario::firstOrFail();

        $response = $this->actingAs($usuario)->post('/proyectos', [
            'titulo' => '',
            'funcion' => '',
            'descripcion' => '',
        ]);

        $response->assertSessionHasErrors(['titulo', 'funcion', 'descripcion']);
        $this->assertDatabaseCount('proyectos', 0);
    }

    public function test_el_formulario_de_habilidades_valida_el_porcentaje(): void
    {
        $usuario = Usuario::firstOrFail();

        $response = $this->actingAs($usuario)->post('/habilidades', [
            'habilidad' => 'Laravel',
            'porcentaje' => 150,
        ]);

        $response->assertSessionHasErrors(['porcentaje']);
        $this->assertDatabaseCount('habilidades', 0);
    }

    public function test_se_puede_crear_un_titulo_academico(): void
    {
        $usuario = Usuario::firstOrFail();

        $response = $this->actingAs($usuario)->post('/titulos', [
            'abreviatura' => 'Ing.',
            'titulo' => 'Ingeniería de Sistemas',
            'estado' => 'actual',
            'nivel' => 'Licenciatura',
            'institucion' => 'Universidad de prueba',
        ]);

        $response->assertRedirect(route('titulos.index'));

        $this->assertDatabaseHas('titulos', [
            'titulo' => 'Ingeniería de Sistemas',
            'usuario_id' => $usuario->id,
        ]);
    }

    public function test_se_puede_actualizar_un_certificado(): void
    {
        $usuario = Usuario::firstOrFail();

        $certificado = Certificado::create([
            'titulo' => 'Certificado anterior',
            'institucion' => 'Institución anterior',
            'fecha' => '2024-01-01',
            'estado' => 'pasado',
            'usuario_id' => $usuario->id,
        ]);

        $response = $this->actingAs($usuario)->put('/certificados/'.$certificado->id, [
            'titulo' => 'Certificado actualizado',
            'institucion' => 'Institución actualizada',
            'fecha' => '2025-06-01',
            'estado' => 'actual',
        ]);

        $response->assertRedirect(route('certificados.index'));

        $this->assertDatabaseHas('certificados', [
            'id' => $certificado->id,
            'titulo' => 'Certificado actualizado',
            'estado' => 'actual',
        ]);
    }

    public function test_los_servicios_sembrados_tienen_portada_y_desarrollo_web_tiene_enlaces(): void
    {
        $this->assertSame(5, Servicio::count());
        $this->assertNotNull(Servicio::where('titulo', 'Desarrollo Web')->firstOrFail()->imagen);

        $desarrollo = Servicio::where('titulo', 'Desarrollo Web')->firstOrFail();
        $this->assertGreaterThan(0, $desarrollo->enlaces()->count());
    }
}
