<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $proyectos = Proyecto::all();
            if ($proyectos->isEmpty()){
                return response()->json([
                    'message' => 'No se encontraron proyectos registrados',
                    'status'  => 404,
                    'data'    => []
                ], 404);
            }
            return response()->view('proyectos.index', compact('proyectos'));

        } catch (Exception $e) {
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
        return response()->view('proyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = validator($request->all(),[
                'titulo' => 'required',
                'funcion' => 'required',
                'descripcion' => 'required',
            ]);

            // Manejar la imagen
            $imagenPath = null;
            if ($request->hasFile('imagen')) {
                $imagen = $request->file('imagen');
                $nombre = Str::slug($request->titulo) . '-' . time() . '.' . $imagen->getClientOriginalExtension();
                // ✅ Guardar en public/assets/img/
                $imagen->move(public_path('assets/img/portafolio'), $nombre);
                $imagenPath = $nombre;
            }
            
            // Crear el nuevo proyecto con los datos validados
            $proyecto = Proyecto::create([
                'titulo'       => $request->titulo,
                'funcion'      => $request->funcion,
                'descripcion'  => $request->descripcion,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin'    => $request->fecha_fin,
                'url'          => $request->url,
                'imagen'       => $imagenPath,
                'usuario_id'   => Auth::id(),
            ]);

            // Redirigir correctamente
            return redirect()->route('admin.dashboard')
                            ->with('success', 'Proyecto creado correctamente.');

        } catch (\Exception $e) {
            // Manejo de errores
            return back()->with('error', 'Error al crear el proyecto: ' . $e->getMessage())
                        ->withInput();
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $proyecto = Proyecto::find($id);
        if (!$proyecto) {
            $data = [
                'message'=> 'Proyecto no encontrado',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }
        return response()->json($proyecto, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $proyecto = Proyecto::where('usuario_id', Auth::id())->findOrFail($id);
            return view('proyectos.edit', compact('proyecto'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Proyecto no encontrado o no tienes permiso para editarlo.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'titulo'      => 'required',
                'funcion'      => 'required',
                'descripcion'       => 'required',
            ]);

            $proyecto = Proyecto::where('usuario_id', Auth::id())->findOrFail($id);

            // Manejar imagen
            $imagenPath = $proyecto->imagen;
            if ($request->hasFile('imagen')) {
                // Eliminar imagen anterior si existe
                if ($imagenPath && file_exists(public_path($imagenPath))) {
                    unlink(public_path($imagenPath));
                }
                $imagen = $request->file('imagen');
                $nombre = Str::slug($request->titulo) . '-' . time() . '.' . $imagen->getClientOriginalExtension();
                $imagen->move(public_path('assets/img/portafolio'), $nombre);
                $imagenPath = $nombre;
            }

            $proyecto->update([
                'titulo'      => $request->titulo,
                'funcion'      => $request->funcion,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin'    => $request->fecha_fin,
                'url'          => $request->url,
                'imagen'       => $imagenPath,
                'descripcion'       => $request->descripcion,
                'usuario_id'  => Auth::id(),
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Proyecto actualizado correctamente.');

        } catch (\Exception $e) {
            Log::error('Error al actualizar proyecto: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al actualizar el proyecto: ' . $e->getMessage())
                ->withInput();
        }

    }

    /**
     * Update partially the specified resource in storage.
     */
    public function updatePartial(Request $request, string $id)
    {
        $proyecto = Proyecto::find($id);
        if (!$proyecto) {
            $data = [
                'message'=> 'Proyecto no encontrado',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }

        if ($request->has('titulo')) {
            $proyecto->titulo = $request->titulo;
        }
        if ($request->has('funcion')) {
            $proyecto->funcion = $request->funcion;
        }
        if ($request->has('fecha_inicio')) {
            $proyecto->fecha_inicio = $request->fecha_inicio;
        }
        if ($request->has('fecha_fin')) {
            $proyecto->fecha_fin = $request->fecha_fin;
        }
        if ($request->has('url')) {
            $proyecto->url = $request->url;
        }
        if ($request->has('estado')) {
            $proyecto->estado = $request->estado;
        }
        if ($request->has('imagen')) {
            $proyecto->imagen = $request->imagen;
        }
        if ($request->has('descripcion')) {
            $proyecto->descripcion = $request->descripcion;
        }
        if ($request->has('usuario_id')) {
            $proyecto->usuario_id = $request->usuario_id;
        }
        $proyecto->save();

        return response()->json($proyecto, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $proyecto = Proyecto::where('id', $id)->where('usuario_id', Auth::id())->firstOrFail();

            if ($proyecto->imagen && file_exists(public_path($proyecto->imagen))) {
                unlink(public_path($proyecto->imagen));
            }

            $proyecto->delete();

            return redirect()->route('admin.dashboard')->with('success', 'Proyecto eliminado correctamente.');

        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'No se pudo eliminar el proyecto.');
        }
        
    }
}
