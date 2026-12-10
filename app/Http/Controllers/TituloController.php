<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Titulo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
class TituloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $titulos = Titulo::all();

            // Verificar si hay resultados
            if ($titulos->isEmpty()) {
                return response()->json([
                    'message' => 'No se encontraron títulos registrados',
                    'status'  => 404,
                    'data'    => []
                ], 404);
            }

            // Respuesta exitosa
            return response()->view('titulos.index', compact('titulos'));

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
        return response()->view('titulos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator($request->all(),[
            'abreviatura' => 'required',
            'titulo' => 'required',
        ]);

        if ($validator->fails()){
            $data = [
                'mesaje'=> 'error en la validacion de los datos',
                'error'=> $validator->errors(),
                'status'=> 400
            ];
            return response()->json($data, 400);
        }

        try {
            // Si el nuevo título es "actual", actualizar todos los anteriores a "pasado"
            if ($request->estado === 'actual') {
                Titulo::where('usuario_id', Auth::id())
                    ->where('estado', 'actual')
                    ->update(['estado' => 'pasado']);
            }

            // Crear el nuevo título
            $titulo = Titulo::create([
                'abreviatura' => $request->abreviatura,
                'titulo'      => $request->titulo,
                'estado'      => $request->estado ?? 'actual',
                'nivel'       => $request->nivel,
                'institucion' => $request->institucion,
                'usuario_id'  => Auth::id(),
            ]);

            // Redirigir correctamente
            return redirect()->route('admin.dashboard')
                            ->with('success', 'Título creado correctamente.');

        } catch (\Exception $e) {
            // Manejo de errores
            return back()->with('error', 'Error al crear el título: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $titulo = Titulo::find($id);
        if (!$titulo) {
            $data = [
                'message' => 'Titulo no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }
        return response()->json($titulo, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $titulo = Titulo::where('usuario_id', Auth::id())->findOrFail($id);
            return view('titulos.edit', compact('titulo'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Título no encontrado o no tienes permiso para editarlo.');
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
                'estado'      => 'required',
                'nivel'       => 'required',
                'institucion' => 'required',
            ]);

            $titulo = Titulo::where('usuario_id', Auth::id())->findOrFail($id);

            // Si el nuevo estado es "actual", actualizar los demás títulos a "pasado"
            if ($request->estado == 'actual') {
                Titulo::where('usuario_id', Auth::id())
                    ->where('id', '!=', $id)
                    ->update(['estado' => 'pasado']);
            }

            $titulo->update([
                'abreviatura' => $request->abreviatura,
                'titulo'      => $request->titulo,
                'estado'      => $request->estado,
                'nivel'       => $request->nivel,
                'institucion' => $request->institucion,
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Título actualizado correctamente.');

        } catch (\Exception $e) {
            Log::error('Error al actualizar título: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al actualizar el título: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update partially the specified resource in storage.
    */
    public function updatePartial(Request $request, string $id) {
        $titulo = Titulo::find($id);
        if (!$titulo) {
            $data = [
                'message' => 'Titulo no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }
        
        if ($request->has('abreviatura')){
            $titulo->abreviatura = $request->abreviatura;
        }

        if ($request->has('titulo')){
            $titulo->titulo = $request->titulo;
        }

        if ($request->has('estado')){
            $titulo->estado = $request->estado;
        }

        if ($request->has('nivel')){
            $titulo->nivel = $request->nivel;
        }

        if ($request->has('institucion')){
            $titulo->institucion = $request->institucion;
        }

        if ($request->has('usuario_id')){
            $titulo->usuario_id = $request->usuario_id;
        }

        $titulo->save();

        $data = [
            'message'=> 'Titulo actualizado parcialmente',
            'titulo' => $titulo,
            'status' =>200
        ];
        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $titulo = Titulo::where('id', $id)->where('usuario_id', Auth::id())->firstOrFail();

            $titulo->delete();

            return redirect()->route('admin.dashboard')->with('success', 'Título eliminado correctamente.');

        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'No se pudo eliminar el título.');
        }
    }
}
