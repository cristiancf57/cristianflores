<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CertificadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $certificados = Certificado::all();

            // Verificar si hay resultados
            if ($certificados->isEmpty()) {
                return response()->json([
                    'message' => 'No se encontraron certificados registrados',
                    'status'  => 404,
                    'data'    => []
                ], 404);
            }

            // Respuesta exitosa
            return response()->view('certificados.index', compact('certificados'));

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
        return response()->view('certificados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator($request->all(),[
            'titulo' => 'required',
            'institucion' => 'required',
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
            // Si el nuevo certificado es "actual", actualizar todos los anteriores a "pasado"
            if ($request->estado === 'actual') {
                Certificado::where('usuario_id', Auth::id())
                    ->where('estado', 'actual')
                    ->update(['estado' => 'pasado']);
            }

            // Crear el nuevo certificado
            $certificado = Certificado::create([
                'titulo'      => $request->titulo,
                'institucion' => $request->institucion,
                'fecha'       => $request->fecha,
                'estado'      => $request->estado ?? 'actual',
                'usuario_id'  => Auth::id(),
            ]);

            // Redirigir correctamente
            return redirect()->route('admin.dashboard')
                            ->with('success', 'Certificado creado correctamente.');

        } catch (\Exception $e) {
            // Manejo de errores
            return back()->with('error', 'Error al crear el certificado: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $certificado = Certificado::find($id);
        if (!$certificado) {
            $data = [
                'message'=> 'Certificado no encontrado',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }
        return response()->json($certificado, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $certificado = Certificado::where('usuario_id', Auth::id())->findOrFail($id);
            return view('certificados.edit', compact('certificado'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Certificado no encontrado o no tienes permiso para editarlo.');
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
                'institucion' => 'required',
            ]);

            $certificado = Certificado::where('usuario_id', Auth::id())->findOrFail($id);

            if ($request->estado == 'actual') {
                Certificado::where('usuario_id', Auth::id())
                    ->where('id', '!=', $id)
                    ->update(['estado' => 'pasado']);
            }

            $certificado->update([
                'titulo'      => $request->titulo,
                'institucion' => $request->institucion,
                'fecha'       => $request->fecha,
                'estado'      => $request->estado,
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Título actualizado correctamente.');

        } catch (\Exception $e) {
            //throw $th;
        }
        $certificado = Certificado::find($id);
        if (!$certificado) {
            $data = [
                'message'=> 'Certificado no encontrado',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }
        $certificado->titulo = $request->titulo;
        $certificado->institucion = $request->institucion;
        $certificado->fecha = $request->fecha;
        $certificado->estado = $request->estado ?? 'actual';
        $certificado->usuario_id = $request->usuario_id;
        $certificado->save();

        $data = [
            'message'=> 'Certificado actualizado',
            'certificado' => $certificado,
            'status' =>200
        ];
        return response()->json($data, 200);
    }

    /**
     * Update partially the specified resource in storage.
    */
    public function updatePartial(Request $request, string $id) {
        $certificado = Certificado::find($id);
        if (!$certificado) {
            $data = [
                'message'=> 'Certificado no encontrado',
                'status'=> 404
            ];
            return response()->json($data, 404);
        }
        
        if ($request->has('titulo')){
            $certificado->titulo = $request->titulo;
        }

        if ($request->has('institucion')){
            $certificado->institucion = $request->institucion;
        }

        if ($request->has('fecha')){
            $certificado->fecha = $request->fecha;
        }

        if ($request->has('estado')){
            $certificado->estado = $request->estado;
        }

        if ($request->has('usuario_id')){
            $certificado->usuario_id = $request->usuario_id;
        }

        $certificado->save();

        $data = [
            'message'=> 'Certificado actualizado parcialmente',
            'certificado' => $certificado,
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
            $certificado = Certificado::where('id', $id)->where('usuario_id', Auth::id())->firstOrFail();

            $certificado->delete();

            return redirect()->route('admin.dashboard')->with('success', 'Certificado eliminado correctamente.');

        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'No se pudo eliminar el Certificado.');
        }
    }
}
