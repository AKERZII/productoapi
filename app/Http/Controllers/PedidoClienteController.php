<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PedidoClienteController extends Controller
{
    private $apiUrl = 'http://localhost:8001/api';

    public function crear(Request $request)
    {
        if (!session('usuario')) {
            return redirect('/login');
        }

        $carrito    = session('carrito', []);
        $usuarioId  = session('usuario')['id'];
        $token      = session('token');

        if (empty($carrito)) {
            return redirect('/carrito')->with('error', 'El carrito está vacío');
        }

        $productos = array_values(array_map(fn($item) => [
            'id'       => $item['id'],
            'cantidad' => $item['cantidad'],
        ], $carrito));

        try {
            $response = Http::withToken($token)
                ->post("{$this->apiUrl}/usuarios/{$usuarioId}/pedidos", [
                    'productos' => $productos,
                ]);

            if ($response->successful()) {
                session()->forget('carrito');
                return redirect('/pedidos')->with('success', 'Pedido creado exitosamente');
            }

            return redirect('/carrito')->with('error', $response->json('message') ?? 'Error al crear pedido');
        } catch (\Exception $e) {
            return redirect('/carrito')->with('error', 'Error al conectar con la API');
        }
    }

    public function index()
    {
        if (!session('usuario')) return redirect('/login');

        $usuarioId = session('usuario')['id'];
        $token     = session('token');

        try {
            $response = Http::withToken($token)
                ->get("{$this->apiUrl}/usuarios/{$usuarioId}/pedidos");
            $pedidos = $response->json('data') ?? [];
        } catch (\Exception $e) {
            $pedidos = [];
        }

        return view('pedidos.index', compact('pedidos'));
    }

    public function show($id)
    {
        if (!session('usuario')) return redirect('/login');

        $usuarioId = session('usuario')['id'];
        $token     = session('token');

        try {
            $response = Http::withToken($token)
                ->get("{$this->apiUrl}/usuarios/{$usuarioId}/pedidos/{$id}");
            $pedido = $response->json('data');
        } catch (\Exception $e) {
            $pedido = null;
        }

        return view('pedidos.detalle', compact('pedido'));
    }

    public function cancelar($id)
    {
        if (!session('usuario')) return redirect('/login');

        $usuarioId = session('usuario')['id'];
        $token     = session('token');

        try {
            Http::withToken($token)
                ->put("{$this->apiUrl}/usuarios/{$usuarioId}/pedidos/{$id}/cancelar");
        } catch (\Exception $e) {}

        return redirect('/pedidos')->with('success', 'Pedido cancelado');
    }
}