<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PedidoApiController;
use App\Http\Controllers\Api\ProductoApiController;

/*
|--------------------------------------------------------------------------
| API REST — One Tap Laundry
|--------------------------------------------------------------------------
| Catálogo público, autenticación por token Bearer (tabla api_tokens con
| hash SHA-256) y gestión de pedidos por usuario.
*/

Route::get('/productos', [ProductoApiController::class, 'index']);
Route::get('/productos/{id}', [ProductoApiController::class, 'show'])->whereNumber('id');

Route::post('/auth/registro', [AuthApiController::class, 'registro'])->middleware('throttle:20,1');
Route::post('/auth/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('api.token')->group(function () {
    Route::post('/auth/logout', [AuthApiController::class, 'logout']);

    Route::get('/usuarios/{usuario}/pedidos', [PedidoApiController::class, 'index'])->whereNumber('usuario');
    Route::post('/usuarios/{usuario}/pedidos', [PedidoApiController::class, 'store'])->whereNumber('usuario');
    Route::get('/usuarios/{usuario}/pedidos/{pedido}', [PedidoApiController::class, 'show'])->whereNumber(['usuario', 'pedido']);
    Route::put('/usuarios/{usuario}/pedidos/{pedido}/cancelar', [PedidoApiController::class, 'cancelar'])->whereNumber(['usuario', 'pedido']);
});

Route::fallback(function () {
    return response()->json(['message' => 'Ruta no encontrada.'], 404);
});
