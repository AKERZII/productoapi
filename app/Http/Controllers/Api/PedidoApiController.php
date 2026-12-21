<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Services\PedidoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PedidoApiController extends Controller
{
    public function __construct(private readonly PedidoService $pedidos)
    {
    }

    public function index(Request $request, int $usuario): JsonResponse
    {
        if ($this->noAutorizado($request, $usuario)) {
            return response()->json(['message' => 'No autorizado para ver pedidos de otro usuario.'], 403);
        }

        $pedidos = Pedido::with('detalles.producto')
            ->where('user_id', $usuario)
            ->latest()
            ->get();

        return response()->json(['data' => $pedidos]);
    }

    public function store(Request $request, int $usuario): JsonResponse
    {
        if ($this->noAutorizado($request, $usuario)) {
            return response()->json(['message' => 'No autorizado para crear pedidos de otro usuario.'], 403);
        }

        $validated = $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|integer|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            $pedido = $this->pedidos->crear($request->user(), $validated['productos']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Pedido creado exitosamente.',
            'data' => $pedido,
        ], 201);
    }

    public function show(Request $request, int $usuario, int $pedido): JsonResponse
    {
        if ($this->noAutorizado($request, $usuario)) {
            return response()->json(['message' => 'No autorizado para ver pedidos de otro usuario.'], 403);
        }

        $pedido = Pedido::with('detalles.producto')
            ->where('user_id', $usuario)
            ->find($pedido);

        if (! $pedido) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        }

        return response()->json(['data' => $pedido]);
    }

    public function cancelar(Request $request, int $usuario, int $pedido): JsonResponse
    {
        if ($this->noAutorizado($request, $usuario)) {
            return response()->json(['message' => 'No autorizado para modificar pedidos de otro usuario.'], 403);
        }

        $pedido = Pedido::where('user_id', $usuario)->find($pedido);

        if (! $pedido) {
            return response()->json(['message' => 'Pedido no encontrado.'], 404);
        }

        try {
            $pedido = $this->pedidos->cancelar($pedido);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Pedido cancelado correctamente.',
            'data' => $pedido,
        ]);
    }

    private function noAutorizado(Request $request, int $usuario): bool
    {
        return (int) $request->user()->id !== $usuario;
    }
}
