<?php

namespace App\Http\Controllers;

use App\Models\MensajeContacto;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuario = Usuario::with([
            'titulos',
            'habilidades',
            'certificados',
            'proyectos',
            'redes',
            'servicios' => fn ($query) => $query->where('estado', 'activo')
                ->with('enlaces')
                ->orderBy('orden')
                ->orderBy('id'),
        ])->orderBy('id')->first();

        if (! $usuario) {
            return response()->json([
                'message' => 'No se encontró el registro',
                'status' => 404,
            ], 404);
        }
        $usuario->titulos = $usuario->titulos->sortByDesc('id');
        $usuario->habilidades = $usuario->habilidades->sortByDesc('id');
        $usuario->certificados = $usuario->certificados->sortByDesc('id');
        $usuario->proyectos = $usuario->proyectos->sortByDesc('id');

        return response()->view('usuarios.listar', compact('usuario'));
        // return view('usuarios.listar', ['usuario' => $usuario]);
        // return response()->json($usuario, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     return view('usuarios.create');
    // }

    // Mostrar formulario de login
    public function login()
    {
        return response()->view('admin.login');
    }

    // Procesar login
    public function loginSubmit(Request $request)
    {
        // Validar
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Intentar autenticar con el guard por defecto (web)
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/admin/dashboard');
        }

        // Credenciales incorrectas (no revelar si el correo existe)
        return back()->withErrors([
            'email' => 'Las credenciales no son correctas.',
        ])->onlyInput('email');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin');
    }

    public function dashboard()
    {
        $usuario = Auth::user();

        // Si no está autenticado, redirigir al login
        if (! $usuario) {
            // return redirect()->route('admin.login');
            return response()->view('admin.login');
        }

        // Cargar relaciones y ordenar
        $usuario->load([
            'titulos',
            'habilidades',
            'certificados',
            'proyectos',
            'redes',
            'servicios' => fn ($query) => $query->withCount('enlaces')
                ->orderBy('orden')
                ->orderByDesc('id'),
        ]);

        // Ordenar relaciones por ID descendente
        $usuario->titulos = $usuario->titulos->sortByDesc('id');
        $usuario->habilidades = $usuario->habilidades->sortByDesc('id');
        $usuario->certificados = $usuario->certificados->sortByDesc('id');
        $usuario->proyectos = $usuario->proyectos->sortByDesc('id');

        // Pasar los datos a la vista
        $mensajesSinLeer = MensajeContacto::where('leido', false)->count();

        return response()->view('admin.dashboard', compact('usuario', 'mensajesSinLeer'));
        // return response()->json($usuario, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator($request->all(), [
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|min:6',
            'rol_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            $data = [
                'mesaje' => 'error en la validacion de los datos',
                'error' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'telefono' => $request->telefono,
            'telefono2' => $request->telefono2,
            'direccion' => $request->direccion,
            'perfil' => $request->perfil ?? 'default.jpg',
            'portada' => $request->portada ?? 'default.jpg',
            'presentacion' => $request->presentacion,
            'descripcion' => $request->descripcion,
            'rol_id' => $request->rol_id ?? 1,
        ]);

        if (! $usuario) {
            $data = [
                'message' => 'error al crear el usuario',
                'status' => 500,
            ];

            return response()->json($data, 500);
        }

        return response()->json($usuario, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        return response()->json($usuario, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        return response()->json($usuario, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }
        // Actualizar los campos del usuario
        $usuario->nombre = $request->nombre;
        $usuario->apellido = $request->apellido;
        $usuario->email = $request->email;
        $usuario->username = $request->username;
        $usuario->password = bcrypt($request->password);
        $usuario->rol_id = $request->rol_id ?? 1;
        $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        $usuario->telefono = $request->telefono;
        $usuario->telefono2 = $request->telefono2;
        $usuario->direccion = $request->direccion;
        $usuario->perfil = $request->perfil ?? 'default.jpg';
        $usuario->portada = $request->portada ?? 'default.jpg';
        $usuario->save();

        return response()->json($usuario, 200);
    }

    /**
     * Update partially the specified resource in storage.
     */
    public function updatePartial(Request $request, string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        if ($request->has('nombre')) {
            $usuario->nombre = $request->nombre;
        }
        if ($request->has('apellido')) {
            $usuario->apellido = $request->apellido;
        }
        if ($request->has('email')) {
            $usuario->email = $request->email;
        }
        if ($request->has('username')) {
            $usuario->username = $request->username;
        }
        if ($request->has('password')) {
            $usuario->password = bcrypt($request->password);
        }
        if ($request->has('rol_id')) {
            $usuario->rol_id = $request->rol_id;
        }
        if ($request->has('fecha_nacimiento')) {
            $usuario->fecha_nacimiento = $request->fecha_nacimiento;
        }
        if ($request->has('telefono')) {
            $usuario->telefono = $request->telefono;
        }
        if ($request->has('telefono2')) {
            $usuario->telefono2 = $request->telefono2;
        }
        if ($request->has('direccion')) {
            $usuario->direccion = $request->direccion;
        }
        if ($request->has('perfil')) {
            $usuario->perfil = $request->perfil;
        }
        if ($request->has('portada')) {
            $usuario->portada = $request->portada;
        }

        $usuario->save();

        return response()->json($usuario, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = Usuario::find($id);
        if (! $usuario) {
            $data = [
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }
        $usuario->delete();

        $data = [
            'message' => 'Usuario eliminado',
            'status' => 200,
        ];

        return response()->json($data, 200);
    }
}
