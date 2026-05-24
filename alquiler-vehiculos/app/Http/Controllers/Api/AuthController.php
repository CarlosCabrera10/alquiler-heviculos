<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users',
            'password'           => 'required|string|min:6|confirmed',
            // Campos exclusivos del cliente
            'dui'                => 'required_if:rol,cliente|nullable|string|max:10|unique:clientes',
            'licencia_conducir'  => 'required_if:rol,cliente|nullable|string|max:20|unique:clientes',
            'telefono'           => 'nullable|string|max:15',
            'fecha_nacimiento'   => 'nullable|date',
            'direccion'          => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'rol'      => 'cliente',
        ]);

        Cliente::create([
            'usuario_id'        => $user->id,
            'dui'               => $data['dui'],
            'licencia_conducir' => $data['licencia_conducir'],
            'telefono'          => $data['telefono'] ?? null,
            'fecha_nacimiento'  => $data['fecha_nacimiento'] ?? null,
            'direccion'         => $data['direccion'] ?? null,
        ]);

        return response()->json(['user' => $user->load('cliente')], 201);
    }

    public function registerAdmin(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'rol'      => 'required|in:admin,empleado',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'rol'      => $data['rol'],
        ]);

        return response()->json(['user' => $user], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciales incorrectas.'],
            ]);
        }

        return response()->json(['user' => $user->load('cliente')]);
    }

    public function logout(Request $request)
    {
        return response()->json(['message' => 'Sesión cerrada.']);
    }
}
