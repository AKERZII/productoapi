<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthClienteController extends Controller
{
    private $apiUrl = 'http://localhost:8001/api';

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        try {
            $response = Http::post("{$this->apiUrl}/auth/login", [
                'email'    => $request->email,
                'password' => $request->password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                session(['usuario' => $data['data'], 'token' => $data['token']]);
                return redirect('/')->with('success', 'Bienvenido ' . $data['data']['nombre']);
            }

            return back()->withErrors(['email' => 'Credenciales incorrectas']);
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Error al conectar con la API']);
        }
    }

    public function registroForm()
    {
        return view('auth.registro');
    }

    public function registro(Request $request)
    {
        $request->validate([
            'nombre'               => 'required',
            'apellido'             => 'required',
            'email'                => 'required|email',
            'password'             => 'required|min:6|confirmed',
        ]);

        try {
            $response = Http::post("{$this->apiUrl}/auth/registro", $request->all());

            if ($response->successful()) {
                return redirect('/login')->with('success', 'Cuenta creada. Inicia sesión.');
            }

            $errors = $response->json('errors') ?? ['email' => $response->json('message')];
            return back()->withErrors($errors);
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Error al conectar con la API']);
        }
    }

    public function logout(Request $request)
    {
        try {
            Http::withToken(session('token'))->post("{$this->apiUrl}/auth/logout");
        } catch (\Exception $e) {}

        session()->forget(['usuario', 'token']);
        return redirect('/')->with('success', 'Sesión cerrada correctamente');
    }
}