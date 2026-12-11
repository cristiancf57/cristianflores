<?php

namespace App\Http\Controllers;

use App\Models\Habilidad;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HabilidadController extends Controller
{
    /**
     * Display a listing of the authenticated user's skills.
     */
    public function index()
    {
        $habilidades = Habilidad::where('usuario_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('habilidades.index', compact('habilidades'));
    }

    /**
     * Show the form for creating a new skill.
     */
    public function create()
    {
        return view('habilidades.create');
    }

    /**
     * Store a newly created skill.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'habilidad' => 'required|string|max:255',
            'porcentaje' => 'required|integer|min:0|max:100',
        ], [
            'habilidad.required' => 'El nombre de la habilidad es obligatorio.',
            'porcentaje.required' => 'El porcentaje es obligatorio.',
            'porcentaje.integer' => 'El porcentaje debe ser un número entero.',
            'porcentaje.min' => 'El porcentaje no puede ser menor que 0.',
            'porcentaje.max' => 'El porcentaje no puede ser mayor que 100.',
        ]);

        try {
            Habilidad::create([
                'lenguaje' => $datos['habilidad'],
                'porcentaje' => $datos['porcentaje'],
                'usuario_id' => Auth::id(),
            ]);

            return redirect()->route('habilidades.index')
                ->with('success', 'Habilidad creada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear habilidad: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo crear la habilidad. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Display the specified skill.
     */
    public function show(string $id)
    {
        $habilidad = Habilidad::where('usuario_id', Auth::id())->find($id);

        if (! $habilidad) {
            return response()->json([
                'message' => 'Habilidad no encontrada',
                'status' => 404,
            ], 404);
        }

        return response()->json($habilidad, 200);
    }

    /**
     * Show the form for editing the specified skill.
     */
    public function edit(string $id)
    {
        try {
            $habilidad = Habilidad::where('usuario_id', Auth::id())->findOrFail($id);

            return view('habilidades.edit', compact('habilidad'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('habilidades.index')
                ->with('error', 'Habilidad no encontrada o no tienes permiso para editarla.');
        }
    }

    /**
     * Update the specified skill.
     */
    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'habilidad' => 'required|string|max:255',
            'porcentaje' => 'required|integer|min:0|max:100',
        ], [
            'habilidad.required' => 'El nombre de la habilidad es obligatorio.',
            'porcentaje.required' => 'El porcentaje es obligatorio.',
            'porcentaje.integer' => 'El porcentaje debe ser un número entero.',
            'porcentaje.min' => 'El porcentaje no puede ser menor que 0.',
            'porcentaje.max' => 'El porcentaje no puede ser mayor que 100.',
        ]);

        try {
            $habilidad = Habilidad::where('usuario_id', Auth::id())->findOrFail($id);

            $habilidad->update([
                'lenguaje' => $datos['habilidad'],
                'porcentaje' => $datos['porcentaje'],
            ]);

            return redirect()->route('habilidades.index')
                ->with('success', 'Habilidad actualizada correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('habilidades.index')
                ->with('error', 'Habilidad no encontrada o no tienes permiso para editarla.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar habilidad: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo actualizar la habilidad. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Update partially the specified skill (API/JSON).
     */
    public function updatePartial(Request $request, string $id)
    {
        $habilidad = Habilidad::where('usuario_id', Auth::id())->find($id);

        if (! $habilidad) {
            return response()->json([
                'message' => 'Habilidad no encontrada',
                'status' => 404,
            ], 404);
        }

        $request->validate([
            'lenguaje' => 'sometimes|required|string|max:255',
            'porcentaje' => 'sometimes|required|integer|min:0|max:100',
        ]);

        $habilidad->fill($request->only(['lenguaje', 'porcentaje']));
        $habilidad->save();

        return response()->json([
            'message' => 'Habilidad actualizada parcialmente',
            'habilidad' => $habilidad,
            'status' => 200,
        ], 200);
    }

    /**
     * Remove the specified skill.
     */
    public function destroy(string $id)
    {
        try {
            $habilidad = Habilidad::where('usuario_id', Auth::id())->findOrFail($id);

            $habilidad->delete();

            return redirect()->route('habilidades.index')
                ->with('success', 'Habilidad eliminada correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('habilidades.index')
                ->with('error', 'Habilidad no encontrada o no tienes permiso para eliminarla.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar habilidad: '.$e->getMessage());

            return redirect()->route('habilidades.index')
                ->with('error', 'No se pudo eliminar la habilidad.');
        }
    }
}
