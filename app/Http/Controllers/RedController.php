<?php

namespace App\Http\Controllers;

use App\Models\Red;
use Illuminate\Http\Request;

class RedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $redes = Red::all();
        if ($redes->isEmpty()) {
            $data = [
                'message' => 'Nose encontro el registro',
                'status' => 200,
            ];

            return response()->json($data, 200);
        }

        return response()->json($redes, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator($request->all(), [
            'plataforma' => 'required',
            'url' => 'required',
            'usuario_id' => 'required|exists:usuarios,id',
        ]);

        if ($validator->fails()) {
            $data = [
                'mesaje' => 'error en la validacion de los datos',
                'error' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        $red = Red::create([
            'plataforma' => $request->plataforma,
            'url' => $request->url,
            'estado' => $request->estado ?? 'activo',
            'usuario_id' => $request->usuario_id,
        ]);

        if (! $red) {
            $data = [
                'mesaje' => 'error al crear el registro',
                'status' => 500,
            ];

            return response()->json($data, 500);
        }

        return response()->json($red, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $red = Red::find($id);
        if (! $red) {
            $data = [
                'message' => 'Red no encontrada',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        return response()->json($red, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $red = Red::find($id);
        if (! $red) {
            $data = [
                'message' => 'Red no encontrada',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        return response()->json($red, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $red = Red::find($id);
        if (! $red) {
            $data = [
                'message' => 'Red no encontrada',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $validator = validator($request->all(), [
            'plataforma' => 'required',
            'url' => 'required',
            'usuario_id' => 'required|exists:usuarios,id',
        ]);

        if ($validator->fails()) {
            $data = [
                'mesaje' => 'error en la validacion de los datos',
                'error' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        $red->update([
            'plataforma' => $request->plataforma,
            'url' => $request->url,
            'usuario_id' => $request->usuario_id,
        ]);

        return response()->json($red, 200);
    }

    /**
     * update partially the specified resource from storage.
     */
    public function updatePartial(Request $request, string $id)
    {
        $red = Red::find($id);
        if (! $red) {
            $data = [
                'message' => 'Red no encontrada',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        if ($request->has('plataforma')) {
            $red->plataforma = $request->plataforma;
        }
        if ($request->has('url')) {
            $red->url = $request->url;
        }
        if ($request->has('usuario_id')) {
            $red->usuario_id = $request->usuario_id;
        }
        $red->save();

        return response()->json($red, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $red = Red::find($id);
        if (! $red) {
            $data = [
                'message' => 'Red no encontrada',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $red->delete();

        return response()->json(['message' => 'Red eliminada correctamente'], 200);
    }
}
