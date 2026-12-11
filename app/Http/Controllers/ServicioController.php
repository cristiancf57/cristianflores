<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicioController extends Controller
{
    /**
     * Display a listing of the services in the admin panel.
     */
    public function index()
    {
        $servicios = Servicio::withCount('enlaces')
            ->where('usuario_id', Auth::id())
            ->orderBy('orden')
            ->orderByDesc('id')
            ->get();

        return view('servicios.index', compact('servicios'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('servicios.create');
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request)
    {
        $this->validarServicio($request);

        try {
            $servicio = Servicio::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'icono' => $request->icono ?: 'bi bi-briefcase',
                'imagen' => $this->guardarArchivo($request->file('imagen'), 'servicios', $request->titulo),
                'url' => $request->url,
                'estado' => $request->estado ?? 'activo',
                'orden' => $request->orden ?? 0,
                'usuario_id' => Auth::id(),
            ]);

            $this->guardarEnlaces($request, $servicio);

            return redirect()->route('servicios.index')
                ->with('success', 'Servicio creado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear servicio: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo crear el servicio: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display a service publicly with its links and image previews.
     */
    public function show(string $id)
    {
        $servicio = Servicio::with(['usuario', 'enlaces'])
            ->where('estado', 'activo')
            ->findOrFail($id);

        return view('servicios.show', compact('servicio'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(string $id)
    {
        try {
            $servicio = Servicio::with('enlaces')
                ->where('usuario_id', Auth::id())
                ->findOrFail($id);

            return view('servicios.edit', compact('servicio'));
        } catch (\Exception $e) {
            return redirect()->route('servicios.index')
                ->with('error', 'Servicio no encontrado o no tienes permiso para editarlo.');
        }
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, string $id)
    {
        try {
            $servicio = Servicio::where('usuario_id', Auth::id())->findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('servicios.index')
                ->with('error', 'Servicio no encontrado o no tienes permiso para editarlo.');
        }

        $this->validarServicio($request);

        try {
            $imagen = $servicio->imagen;

            if ($request->hasFile('imagen')) {
                $this->eliminarArchivo($imagen, 'servicios');
                $imagen = $this->guardarArchivo($request->file('imagen'), 'servicios', $request->titulo);
            }

            $servicio->update([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'icono' => $request->icono ?: 'bi bi-briefcase',
                'imagen' => $imagen,
                'url' => $request->url,
                'estado' => $request->estado ?? 'activo',
                'orden' => $request->orden ?? 0,
            ]);

            $this->actualizarEnlaces($request, $servicio);

            return redirect()->route('servicios.index')
                ->with('success', 'Servicio actualizado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar servicio: '.$e->getMessage());

            return back()
                ->with('error', 'No se pudo actualizar el servicio: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update partially the specified service (API/JSON).
     */
    public function updatePartial(Request $request, string $id)
    {
        $servicio = Servicio::where('usuario_id', Auth::id())->find($id);

        if (! $servicio) {
            return response()->json([
                'message' => 'Servicio no encontrado',
                'status' => 404,
            ], 404);
        }

        if ($request->has('titulo')) {
            $servicio->titulo = $request->titulo;
        }
        if ($request->has('descripcion')) {
            $servicio->descripcion = $request->descripcion;
        }
        if ($request->has('icono')) {
            $servicio->icono = $request->icono;
        }
        if ($request->has('url')) {
            $servicio->url = $request->url;
        }
        if ($request->has('estado')) {
            $servicio->estado = $request->estado;
        }
        if ($request->has('orden')) {
            $servicio->orden = $request->orden;
        }

        $servicio->save();

        return response()->json($servicio, 200);
    }

    /**
     * Remove the specified service and its links/images.
     */
    public function destroy(string $id)
    {
        try {
            $servicio = Servicio::with('enlaces')
                ->where('usuario_id', Auth::id())
                ->findOrFail($id);

            foreach ($servicio->enlaces as $enlace) {
                $this->eliminarArchivo($enlace->imagen, 'servicios/enlaces');
            }

            $this->eliminarArchivo($servicio->imagen, 'servicios');
            $servicio->delete();

            return redirect()->route('servicios.index')
                ->with('success', 'Servicio eliminado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar servicio: '.$e->getMessage());

            return redirect()->route('servicios.index')
                ->with('error', 'No se pudo eliminar el servicio.');
        }
    }

    /**
     * Validate the service and its links.
     */
    private function validarServicio(Request $request): void
    {
        $request->validate([
            'titulo' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'icono' => 'nullable|string|max:100',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'url' => 'nullable|url|max:500',
            'estado' => 'required|in:activo,inactivo',
            'orden' => 'nullable|integer|min:0|max:9999',
            'enlaces' => 'nullable|array',
            'enlaces.*.id' => 'nullable|integer',
            'enlaces.*.titulo' => 'required_with:enlaces.*.url|nullable|string|max:150',
            'enlaces.*.url' => 'required_with:enlaces.*.titulo|nullable|url|max:500',
            'enlaces.*.descripcion' => 'nullable|string|max:255',
            'enlaces.*.imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'enlaces_eliminar' => 'nullable|array',
            'enlaces_eliminar.*' => 'integer',
        ], [
            'titulo.required' => 'El título del servicio es obligatorio.',
            'url.url' => 'La URL principal debe ser un enlace válido.',
            'enlaces.*.url.required_with' => 'Cada enlace debe tener una URL.',
            'enlaces.*.titulo.required_with' => 'Cada enlace debe tener un título.',
            'enlaces.*.url.url' => 'La URL de cada enlace debe ser válida.',
        ]);
    }

    /**
     * Save the links sent from the create form.
     */
    private function guardarEnlaces(Request $request, Servicio $servicio): void
    {
        foreach ($request->input('enlaces', []) as $indice => $datos) {
            if (empty($datos['titulo']) && empty($datos['url'])) {
                continue;
            }

            $servicio->enlaces()->create([
                'titulo' => $datos['titulo'] ?? 'Enlace',
                'url' => $datos['url'] ?? '',
                'descripcion' => $datos['descripcion'] ?? null,
                'imagen' => $this->guardarArchivo(
                    $request->file("enlaces.$indice.imagen"),
                    'servicios/enlaces',
                    $datos['titulo'] ?? $servicio->titulo
                ),
                'orden' => $indice,
            ]);
        }
    }

    /**
     * Update, create and remove links from the edit form.
     */
    private function actualizarEnlaces(Request $request, Servicio $servicio): void
    {
        $eliminar = $request->input('enlaces_eliminar', []);

        if (! empty($eliminar)) {
            $enlaces = $servicio->enlaces()->whereIn('id', $eliminar)->get();

            foreach ($enlaces as $enlace) {
                $this->eliminarArchivo($enlace->imagen, 'servicios/enlaces');
                $enlace->delete();
            }
        }

        foreach ($request->input('enlaces', []) as $indice => $datos) {
            $enlace = ! empty($datos['id'])
                ? $servicio->enlaces()->find($datos['id'])
                : null;

            if (! $enlace && empty($datos['titulo']) && empty($datos['url'])) {
                continue;
            }

            if (! $enlace) {
                $servicio->enlaces()->create([
                    'titulo' => $datos['titulo'] ?? 'Enlace',
                    'url' => $datos['url'] ?? '',
                    'descripcion' => $datos['descripcion'] ?? null,
                    'imagen' => $this->guardarArchivo(
                        $request->file("enlaces.$indice.imagen"),
                        'servicios/enlaces',
                        $datos['titulo'] ?? $servicio->titulo
                    ),
                    'orden' => $indice,
                ]);

                continue;
            }

            $imagen = $enlace->imagen;

            if ($request->hasFile("enlaces.$indice.imagen")) {
                $this->eliminarArchivo($imagen, 'servicios/enlaces');
                $imagen = $this->guardarArchivo(
                    $request->file("enlaces.$indice.imagen"),
                    'servicios/enlaces',
                    $datos['titulo'] ?? $servicio->titulo
                );
            }

            $enlace->update([
                'titulo' => $datos['titulo'] ?? $enlace->titulo,
                'url' => $datos['url'] ?? $enlace->url,
                'descripcion' => $datos['descripcion'] ?? $enlace->descripcion,
                'imagen' => $imagen,
                'orden' => $indice,
            ]);
        }
    }

    /**
     * Store an uploaded file on the public disk and return its name.
     */
    private function guardarArchivo($archivo, string $carpeta, ?string $prefijo = null): ?string
    {
        if (! $archivo) {
            return null;
        }

        $extension = $archivo->extension() ?: $archivo->getClientOriginalExtension();
        $nombre = Str::slug($prefijo ?: 'archivo').'-'.uniqid().'.'.$extension;

        Storage::disk('public')->putFileAs($carpeta, $archivo, $nombre);

        return $nombre;
    }

    /**
     * Delete an image from the persistent disk and the legacy public location.
     */
    private function eliminarArchivo(?string $nombre, string $carpeta): void
    {
        if (! $nombre) {
            return;
        }

        Storage::disk('public')->delete($carpeta.'/'.$nombre);

        $ruta = public_path('assets/img/'.$carpeta.'/'.$nombre);

        if (File::exists($ruta)) {
            File::delete($ruta);
        }
    }
}
