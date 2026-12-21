<?php

use App\Http\Controllers\AuthClienteController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\PedidoClienteController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

// Páginas públicas
Route::get('/', [PaginaController::class, 'inicio']);
Route::get('/nosotros', [PaginaController::class, 'nosotros']);
Route::get('/catalogo', [PaginaController::class, 'catalogo']);
Route::get('/catalogo/{id}', [PaginaController::class, 'detalle']);
Route::get('/contacto', [PaginaController::class, 'contacto']);

// Carrito (sesión)
Route::get('/carrito', [CarritoController::class, 'index']);
Route::post('/carrito/agregar', [CarritoController::class, 'agregar']);
Route::post('/carrito/actualizar', [CarritoController::class, 'actualizar']);
Route::post('/carrito/eliminar', [CarritoController::class, 'eliminar']);
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar']);

// Autenticación de clientes (web)
Route::get('/login', [AuthClienteController::class, 'loginForm']);
Route::post('/login', [AuthClienteController::class, 'login']);
Route::get('/registro', [AuthClienteController::class, 'registroForm']);
Route::post('/registro', [AuthClienteController::class, 'registro']);
Route::post('/logout', [AuthClienteController::class, 'logout']);

// Cuenta y pedidos (requieren sesión de cliente)
Route::get('/perfil', [PerfilController::class, 'index']);
Route::post('/pedidos/crear', [PedidoClienteController::class, 'crear']);
Route::get('/pedidos', [PedidoClienteController::class, 'index']);
Route::get('/pedidos/{id}', [PedidoClienteController::class, 'show']);
Route::post('/pedidos/{id}/cancelar', [PedidoClienteController::class, 'cancelar']);
