<?php

namespace App\Http\Controllers;

use App\Models\Certificado;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CertificadoController extends Controller
{
    /**
     * Display a listing of the authenticated user's certificates.
     */
    public function index()
    {
        $certificados = Certificado::where('usuario_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('certificados.index', compact('certificados'));
    }

    /**
     * Show the form for creating a new certificate.
     */
    public function create()
    {
        return view('certificados.create');
    }

    /**
     * Store a newly created certificate.
     */
    public function store(Request $request)
    {
        $datos = $this->validarCertificado($request);

        try {
            if ($datos['estado'] === 'actual') {
                Certificado::where('usuario_id', Auth::id())
                    ->where('estado', 'actual')
                    ->update(['estado' => 'pasado']);
            }

            Certificado::create($datos + ['usuario_id' => Auth::id()]);

            return redirect()->route('certificados.index')
                ->with('success', 'Certificado creado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear certificado: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo crear el certificado. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Display the specified certificate.
     */
    public function show(string $id)
    {
        $certificado = Certificado::where('usuario_id', Auth::id())->find($id);

        if (! $certificado) {
            return response()->json([
                'message' => 'Certificado no encontrado',
                'status' => 404,
            ], 404);
        }

        return response()->json($certificado, 200);
    }

    /**
     * Show the form for editing the specified certificate.
     */
    public function edit(string $id)
    {
        try {
            $certificado = Certificado::where('usuario_id', Auth::id())->findOrFail($id);

            return view('certificados.edit', compact('certificado'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('certificados.index')
                ->with('error', 'Certificado no encontrado o no tienes permiso para editarlo.');
        }
    }

    /**
     * Update the specified certificate.
     */
    public function update(Request $request, string $id)
    {
        $datos = $this->validarCertificado($request);

        try {
            $certificado = Certificado::where('usuario_id', Auth::id())->findOrFail($id);

            if ($datos['estado'] === 'actual') {
                Certificado::where('usuario_id', Auth::id())
                    ->where('id', '!=', $certificado->id)
                    ->where('estado', 'actual')
                    ->update(['estado' => 'pasado']);
            }

            $certificado->update($datos);

            return redirect()->route('certificados.index')
                ->with('success', 'Certificado actualizado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('certificados.index')
                ->with('error', 'Certificado no encontrado o no tienes permiso para editarlo.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar certificado: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo actualizar el certificado. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Update partially the specified certificate (API/JSON).
     */
    public function updatePartial(Request $request, string $id)
    {
        $certificado = Certificado::where('usuario_id', Auth::id())->find($id);

        if (! $certificado) {
            return response()->json([
                'message' => 'Certificado no encontrado',
                'status' => 404,
            ], 404);
        }

        $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'institucion' => 'sometimes|required|string|max:255',
            'fecha' => 'sometimes|nullable|date',
            'estado' => 'sometimes|required|in:actual,pasado',
        ]);

        $certificado->fill($request->only(['titulo', 'institucion', 'fecha', 'estado']));
        $certificado->save();

        return response()->json([
            'message' => 'Certificado actualizado parcialmente',
            'certificado' => $certificado,
            'status' => 200,
        ], 200);
    }

    /**
     * Remove the specified certificate.
     */
    public function destroy(string $id)
    {
        try {
            $certificado = Certificado::where('usuario_id', Auth::id())->findOrFail($id);

            $certificado->delete();

            return redirect()->route('certificados.index')
                ->with('success', 'Certificado eliminado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('certificados.index')
                ->with('error', 'Certificado no encontrado o no tienes permiso para eliminarlo.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar certificado: '.$e->getMessage());

            return redirect()->route('certificados.index')
                ->with('error', 'No se pudo eliminar el certificado.');
        }
    }

    /**
     * Validate the certificate form.
     */
    private function validarCertificado(Request $request): array
    {
        return $request->validate([
            'titulo' => 'required|string|max:255',
            'institucion' => 'required|string|max:255',
            'fecha' => 'nullable|date',
            'estado' => 'required|in:actual,pasado',
        ], [
            'titulo.required' => 'El título del certificado es obligatorio.',
            'institucion.required' => 'La institución es obligatoria.',
            'fecha.date' => 'La fecha del certificado no es válida.',
            'estado.required' => 'El estado del certificado es obligatorio.',
            'estado.in' => 'El estado del certificado no es válido.',
        ]);
    }
}
