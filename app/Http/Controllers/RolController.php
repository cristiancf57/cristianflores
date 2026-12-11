<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Rol::all();
        if ($roles->isEmpty()) {
            $data = [
                'message' => 'Nose encontro el registro',
                'status' => 200,
            ];

            return response()->json($data, 200);
        }

        return response()->json($roles);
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
            'abreviatura' => 'required',
            'cargo' => 'required',
        ]);

        if ($validator->fails()) {
            $data = [
                'mesaje' => 'error en la validacion de los datos',
                'error' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        $actividad = Rol::create([
            'abreviatura' => $request->abreviatura,
            'cargo' => $request->cargo,
            'estado' => $request->estado ?? 'activo',
        ]);

        if (! $actividad) {
            $data = [
                'message' => 'Error al crear los registros',
                'status' => 500,
            ];

            return response()->json($data, 500);
        }

        return response()->json($actividad, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $roles = Rol::find($id);
        if (! $roles) {
            $data = [
                'message' => 'rol no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        return response()->json($roles);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $roles = Rol::find($id);
        if (! $roles) {
            $data = [
                'message' => 'rol no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        return response()->json($roles);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $roles = Rol::find($id);
        if (! $roles) {
            $data = [
                'message' => 'rol no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }
        $roles->abreviatura = $request->abreviatura;
        $roles->cargo = $request->cargo;
        $roles->estado = $request->estado ?? 'activo';
        $roles->save();

        $data = [
            'message' => 'rol actualizado',
            'rol' => $roles,
            'status' => 200,
        ];

        return response()->json($data, 200);
    }

    /**
     * Update partially the specified resource in storage.
     */
    public function updatePartial(Request $request, string $id)
    {
        $roles = Rol::find($id);
        if (! $roles) {
            $data = [
                'message' => 'rol no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        if ($request->has('abreviatura')) {
            $roles->abreviatura = $request->abreviatura;
        }

        if ($request->has('cargo')) {
            $roles->cargo = $request->cargo;
        }

        if ($request->has('estado')) {
            $roles->estado = $request->estado;
        }

        $roles->save();

        $data = [
            'message' => 'rol actualizado',
            'rol' => $roles,
            'status' => 200,
        ];

        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $roles = Rol::find($id);
        if (! $roles) {
            $data = [
                'message' => 'rol no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $roles->delete();

        $data = [
            'message' => 'rol eliminado',
            'status' => 200,
        ];

        return response()->json($data, 200);
    }
}
