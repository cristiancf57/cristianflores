<?php

namespace App\Http\Controllers;

use App\Models\Titulo;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TituloController extends Controller
{
    /**
     * Display a listing of the authenticated user's academic titles.
     */
    public function index()
    {
        $titulos = Titulo::where('usuario_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('titulos.index', compact('titulos'));
    }

    /**
     * Show the form for creating a new academic title.
     */
    public function create()
    {
        return view('titulos.create');
    }

    /**
     * Store a newly created academic title.
     */
    public function store(Request $request)
    {
        $datos = $this->validarTitulo($request);

        try {
            if ($datos['estado'] === 'actual') {
                Titulo::where('usuario_id', Auth::id())
                    ->where('estado', 'actual')
                    ->update(['estado' => 'pasado']);
            }

            Titulo::create($datos + ['usuario_id' => Auth::id()]);

            return redirect()->route('titulos.index')
                ->with('success', 'Título creado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear título: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo crear el título. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Display the specified academic title.
     */
    public function show(string $id)
    {
        $titulo = Titulo::where('usuario_id', Auth::id())->find($id);

        if (! $titulo) {
            return response()->json([
                'message' => 'Título no encontrado',
                'status' => 404,
            ], 404);
        }

        return response()->json($titulo, 200);
    }

    /**
     * Show the form for editing the specified academic title.
     */
    public function edit(string $id)
    {
        try {
            $titulo = Titulo::where('usuario_id', Auth::id())->findOrFail($id);

            return view('titulos.edit', compact('titulo'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('titulos.index')
                ->with('error', 'Título no encontrado o no tienes permiso para editarlo.');
        }
    }

    /**
     * Update the specified academic title.
     */
    public function update(Request $request, string $id)
    {
        $datos = $this->validarTitulo($request);

        try {
            $titulo = Titulo::where('usuario_id', Auth::id())->findOrFail($id);

            if ($datos['estado'] === 'actual') {
                Titulo::where('usuario_id', Auth::id())
                    ->where('id', '!=', $titulo->id)
                    ->where('estado', 'actual')
                    ->update(['estado' => 'pasado']);
            }

            $titulo->update($datos);

            return redirect()->route('titulos.index')
                ->with('success', 'Título actualizado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('titulos.index')
                ->with('error', 'Título no encontrado o no tienes permiso para editarlo.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar título: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo actualizar el título. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Update partially the specified academic title (API/JSON).
     */
    public function updatePartial(Request $request, string $id)
    {
        $titulo = Titulo::where('usuario_id', Auth::id())->find($id);

        if (! $titulo) {
            return response()->json([
                'message' => 'Título no encontrado',
                'status' => 404,
            ], 404);
        }

        $request->validate([
            'abreviatura' => 'sometimes|required|string|max:20',
            'titulo' => 'sometimes|required|string|max:255',
            'estado' => 'sometimes|required|in:actual,pasado',
            'nivel' => 'sometimes|required|string|max:100',
            'institucion' => 'sometimes|required|string|max:255',
        ]);

        $titulo->fill($request->only(['abreviatura', 'titulo', 'estado', 'nivel', 'institucion']));
        $titulo->save();

        return response()->json([
            'message' => 'Título actualizado parcialmente',
            'titulo' => $titulo,
            'status' => 200,
        ], 200);
    }

    /**
     * Remove the specified academic title.
     */
    public function destroy(string $id)
    {
        try {
            $titulo = Titulo::where('usuario_id', Auth::id())->findOrFail($id);

            $titulo->delete();

            return redirect()->route('titulos.index')
                ->with('success', 'Título eliminado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('titulos.index')
                ->with('error', 'Título no encontrado o no tienes permiso para eliminarlo.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar título: '.$e->getMessage());

            return redirect()->route('titulos.index')
                ->with('error', 'No se pudo eliminar el título.');
        }
    }

    /**
     * Validate the academic title form.
     */
    private function validarTitulo(Request $request): array
    {
        return $request->validate([
            'abreviatura' => 'required|string|max:20',
            'titulo' => 'required|string|max:255',
            'estado' => 'required|in:actual,pasado',
            'nivel' => 'required|string|max:100',
            'institucion' => 'required|string|max:255',
        ], [
            'abreviatura.required' => 'La abreviatura del título es obligatoria.',
            'titulo.required' => 'El nombre del título es obligatorio.',
            'estado.required' => 'El estado del título es obligatorio.',
            'estado.in' => 'El estado del título no es válido.',
            'nivel.required' => 'El nivel académico es obligatorio.',
            'institucion.required' => 'La institución es obligatoria.',
        ]);
    }
}
