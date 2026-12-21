<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;

class ProductoApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Producto::orderBy('id')->get(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $producto = Producto::find($id);

        if (! $producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json(['data' => $producto]);
    }
}
