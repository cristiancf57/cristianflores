<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the authenticated user's projects.
     */
    public function index()
    {
        $proyectos = Proyecto::where('usuario_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('proyectos.index', compact('proyectos'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        return view('proyectos.create');
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $datos = $this->validarProyecto($request);

        try {
            $datos['imagen'] = $this->guardarImagen($request, $datos['titulo']);
            $datos['usuario_id'] = Auth::id();

            Proyecto::create($datos);

            return redirect()->route('proyectos.index')
                ->with('success', 'Proyecto creado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear proyecto: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo crear el proyecto. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Display the specified project.
     */
    public function show(string $id)
    {
        $proyecto = Proyecto::where('usuario_id', Auth::id())->find($id);

        if (! $proyecto) {
            return response()->json([
                'message' => 'Proyecto no encontrado',
                'status' => 404,
            ], 404);
        }

        return response()->json($proyecto, 200);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(string $id)
    {
        try {
            $proyecto = Proyecto::where('usuario_id', Auth::id())->findOrFail($id);

            return view('proyectos.edit', compact('proyecto'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('proyectos.index')
                ->with('error', 'Proyecto no encontrado o no tienes permiso para editarlo.');
        }
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, string $id)
    {
        $datos = $this->validarProyecto($request);

        try {
            $proyecto = Proyecto::where('usuario_id', Auth::id())->findOrFail($id);

            if ($request->hasFile('imagen')) {
                $this->eliminarImagen($proyecto->imagen);
                $datos['imagen'] = $this->guardarImagen($request, $datos['titulo']);
            }

            $proyecto->update($datos);

            return redirect()->route('proyectos.index')
                ->with('success', 'Proyecto actualizado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('proyectos.index')
                ->with('error', 'Proyecto no encontrado o no tienes permiso para editarlo.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar proyecto: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo actualizar el proyecto. Inténtalo nuevamente.')
                ->withInput();
        }
    }

    /**
     * Update partially the specified project (API/JSON).
     */
    public function updatePartial(Request $request, string $id)
    {
        $proyecto = Proyecto::where('usuario_id', Auth::id())->find($id);

        if (! $proyecto) {
            return response()->json([
                'message' => 'Proyecto no encontrado',
                'status' => 404,
            ], 404);
        }

        $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'funcion' => 'sometimes|nullable|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
            'fecha_inicio' => 'sometimes|nullable|date',
            'fecha_fin' => 'sometimes|nullable|date|after_or_equal:fecha_inicio',
            'url' => 'sometimes|nullable|url|max:255',
        ]);

        $proyecto->fill($request->only([
            'titulo',
            'funcion',
            'descripcion',
            'fecha_inicio',
            'fecha_fin',
            'url',
        ]));

        $proyecto->save();

        return response()->json($proyecto, 200);
    }

    /**
     * Remove the specified project.
     */
    public function destroy(string $id)
    {
        try {
            $proyecto = Proyecto::where('usuario_id', Auth::id())->findOrFail($id);

            $this->eliminarImagen($proyecto->imagen);
            $proyecto->delete();

            return redirect()->route('proyectos.index')
                ->with('success', 'Proyecto eliminado correctamente.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('proyectos.index')
                ->with('error', 'Proyecto no encontrado o no tienes permiso para eliminarlo.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar proyecto: '.$e->getMessage());

            return redirect()->route('proyectos.index')
                ->with('error', 'No se pudo eliminar el proyecto.');
        }
    }

    /**
     * Validate the project form.
     */
    private function validarProyecto(Request $request): array
    {
        return $request->validate([
            'titulo' => 'required|string|max:255',
            'funcion' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'url' => 'nullable|url|max:255',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ], [
            'titulo.required' => 'El título del proyecto es obligatorio.',
            'funcion.required' => 'La función del proyecto es obligatoria.',
            'descripcion.required' => 'La descripción del proyecto es obligatoria.',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',
            'url.url' => 'La URL del proyecto debe ser un enlace válido.',
            'imagen.image' => 'La imagen debe ser un archivo de imagen válido.',
            'imagen.max' => 'La imagen no debe superar los 2 MB.',
        ]);
    }

    /**
     * Store the uploaded project image and return its file name.
     */
    private function guardarImagen(Request $request, string $titulo): ?string
    {
        if (! $request->hasFile('imagen')) {
            return null;
        }

        $archivo = $request->file('imagen');
        $nombre = Str::slug($titulo).'-'.uniqid().'.'.($archivo->extension() ?: 'jpg');

        Storage::disk('public')->putFileAs('portafolio', $archivo, $nombre);

        return $nombre;
    }

    /**
     * Delete a project image from the public and persistent disks.
     */
    private function eliminarImagen(?string $nombre): void
    {
        if (! $nombre || $nombre === 'default.jpg') {
            return;
        }

        Storage::disk('public')->delete('portafolio/'.$nombre);

        $ruta = public_path('assets/img/portafolio/'.$nombre);

        if (File::exists($ruta)) {
            File::delete($ruta);
        }
    }
}
