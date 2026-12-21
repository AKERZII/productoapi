<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    public function registro(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'telefono' => 'nullable|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $usuario = User::create($validated);

        return response()->json([
            'message' => 'Cuenta creada correctamente.',
            'data' => $usuario->only(['id', 'nombre', 'apellido', 'email', 'telefono']),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = User::where('email', $credentials['email'])->first();

        if (! $usuario || ! Hash::check($credentials['password'], $usuario->password)) {
            return response()->json(['message' => 'Credenciales incorrectas.'], 401);
        }

        $token = $usuario->issueApiToken($request->userAgent() ?: 'api');

        return response()->json([
            'message' => 'Autenticación correcta.',
            'data' => $usuario->only(['id', 'nombre', 'apellido', 'email', 'telefono']),
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('api_token');

        if ($token) {
            $token->delete();
        }

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
