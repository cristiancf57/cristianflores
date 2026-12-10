<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habilidad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
class HabilidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $habilidades = Habilidad::all();

            // Verificar si hay resultados
            if ($habilidades->isEmpty()) {
                return response()->json([
                    'message' => 'No se encontraron habilidades registradas',
                    'status'  => 404,
                    'data'    => []
                ], 404);
            }

            // Respuesta exitosa
            return response()->view('habilidades.index', compact('habilidades'));

        } catch (Exception $e) {
            // Error general: captura cualquier otra excepción
            return response()->json([
                'message' => 'Error interno del servidor',
                'status'  => 500,
                'error'   => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado'
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->view('habilidades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator($request->all(),[
            'habilidad' => 'required',
        ]);

        if ($validator->fails()){
            $data = [
                'message'=> 'error en la validacion de los datos',
                'error'=> $validator->errors(),
                'status'=> 400
            ];
            return response()->json($data, 400);
        }

        try {
            // Crear el nuevo habildad
            $titulo = Habilidad::create([
                'lenguaje' => $request->habilidad,
                'porcentaje' => $request->porcentaje,
                'usuario_id'  => Auth::id(),
            ]);

            // Redirigir correctamente
            return redirect()->route('admin.dashboard')
                            ->with('success', 'Habilidad creado correctamente.');

        } catch (\Exception $e) {
            // Manejo de errores
            return back()->with('error', 'Error al crear el habilidad: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $habilidad = Habilidad::find($id);
        if (!$habilidad) {
            $data = [
                'message'=> 'Habilidad no encontrada',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }
        return response()->json($habilidad, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $habilidad = Habilidad::where('usuario_id', Auth::id())->findOrFail($id);
            return view('habilidades.edit', compact('habilidad'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Habilidad no encontrada o no tienes permiso para editarlo.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'habilidad'      => 'required',
                'porcentaje'      => 'required',
            ]);

            $habilidad = Habilidad::where('usuario_id', Auth::id())->findOrFail($id);

            $habilidad->update([
                'lenguaje' => $request->habilidad,
                'porcentaje'=> $request->porcentaje,
                'usuario_id'  => Auth::id(),
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Habilidad actualizada correctamente.');

        } catch (\Exception $e) {
            Log::error('Error al actualizar habilidad: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al actualizar la habilidad: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update partially the specified resource in storage.
     */
    public function updatePartial(Request $request, string $id) {
        $habilidad = Habilidad::find($id);
        if (!$habilidad) {
            $data = [
                'message'=> 'Habilidad no encontrada',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }

        if ($request->has('lenguaje')){
            $habilidad->lenguaje = $request->lenguaje;
        }

        if ($request->has('porcentaje')){
            $habilidad->porcentaje = $request->porcentaje;
        }

        if ($request->has('usuario_id')){
            $habilidad->usuario_id = $request->usuario_id;
        }

        $habilidad->save();

        $data = [
            'message'=> 'Habilidad actualizada parcialmente',
            'habilidad' => $habilidad,
            'status'=> 200
        ];
        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $habilidad = Habilidad::where('id', $id)->where('usuario_id', Auth::id())->firstOrFail();

            $habilidad->delete();

            return redirect()->route('admin.dashboard')->with('success', 'Habilidad eliminada correctamente.');

        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'No se pudo eliminar la habilidad.');
        }
    }
}
