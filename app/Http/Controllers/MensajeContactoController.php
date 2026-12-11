<?php

namespace App\Http\Controllers;

use App\Models\MensajeContacto;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MensajeContactoController extends Controller
{
    /**
     * Store a new contact message from the public portfolio.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'asunto' => 'required|string|max:150',
            'mensaje' => 'required|string|min:10|max:5000',
        ], [
            'nombre.required' => 'Tu nombre es obligatorio.',
            'email.required' => 'Tu correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'asunto.required' => 'El asunto es obligatorio.',
            'mensaje.required' => 'El mensaje es obligatorio.',
            'mensaje.min' => 'El mensaje debe tener al menos 10 caracteres.',
            'mensaje.max' => 'El mensaje no debe superar los 5000 caracteres.',
        ]);

        try {
            MensajeContacto::create($datos);

            return redirect()
                ->to(route('usuarios.index').'#contact')
                ->with('contact_success', '¡Gracias por escribirme! Tu mensaje fue enviado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al guardar mensaje de contacto: '.$e->getMessage());

            return redirect()
                ->to(route('usuarios.index').'#contact')
                ->withErrors(['mensaje' => 'No se pudo enviar el mensaje. Inténtalo nuevamente.'])
                ->withInput();
        }
    }

    /**
     * Display the contact messages inbox.
     */
    public function index()
    {
        $mensajes = MensajeContacto::orderByDesc('id')
            ->paginate(15);

        $sinLeer = MensajeContacto::where('leido', false)->count();

        return view('admin.mensajes.index', compact('mensajes', 'sinLeer'));
    }

    /**
     * Toggle the read status of a message.
     */
    public function toggleLeido(string $id)
    {
        try {
            $mensaje = MensajeContacto::findOrFail($id);
            $mensaje->update(['leido' => ! $mensaje->leido]);

            return redirect()->route('admin.mensajes.index')
                ->with('success', $mensaje->leido
                    ? 'Mensaje marcado como leído.'
                    : 'Mensaje marcado como no leído.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.mensajes.index')
                ->with('error', 'Mensaje no encontrado.');
        }
    }

    /**
     * Remove a message from the inbox.
     */
    public function destroy(string $id)
    {
        try {
            $mensaje = MensajeContacto::findOrFail($id);
            $mensaje->delete();

            return redirect()->route('admin.mensajes.index')
                ->with('success', 'Mensaje eliminado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.mensajes.index')
                ->with('error', 'Mensaje no encontrado.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar mensaje de contacto: '.$e->getMessage());

            return redirect()->route('admin.mensajes.index')
                ->with('error', 'No se pudo eliminar el mensaje.');
        }
    }
}
