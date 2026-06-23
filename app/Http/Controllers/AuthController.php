<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        // 1. Validar los datos de entrada
        $credentials = $request->validate([
            'user'     => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Intentar autenticar (Laravel buscará la columna 'user' en tu tabla de usuarios)
        if (!Auth::attempt($credentials)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401); // <-- Corregido response()
        }

        // 3. Obtener el usuario autenticado
        $user = Auth::user();

        // 4. Generar el token de Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Responder con el token generado
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user
        ]);
    }

    public function register(Request $request)
    {
        // 1. Validar los datos de entrada
        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'user'     => 'required|string|max:255|unique:users,user', // Valida que el usuario sea único
            'password' => ['required', 'confirmed', Password::defaults()], // Requiere 'password_confirmation' en el request
        ]);

        // 2. Crear el usuario en la base de datos
        $user = User::create([
            'name'     => $validatedData['name'],
            'user'     => $validatedData['user'],
            'role'     => 'admin',
            'password' => Hash::make($validatedData['password']), // <-- SIEMPRE encriptar la contraseña
        ]);

        // 3. Generar el token de Sanctum automáticamente
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Responder con los datos del usuario y el token de acceso
        return response()->json([
            'message'      => 'Usuario registrado exitosamente',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user
        ], 201); // Código HTTP 201: Created
    }


    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }

    public function me()
    {
        return response()->json(Auth::guard('api')->user());
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ]);
    }
}
