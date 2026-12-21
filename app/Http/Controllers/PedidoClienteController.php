<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;
use App\Services\PedidoService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PedidoClienteController extends Controller
{
    public function __construct(private readonly PedidoService $pedidos)
    {
    }

    public function crear(Request $request)
    {
        if (! session('usuario')) {
            return redirect('/login')->with('error', 'Inicia sesión para realizar tu pedido.');
        }

        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect('/carrito')->with('error', 'El carrito está vacío');
        }

        $usuario = User::find(session('usuario')['id']);

        if (! $usuario) {
            $request->session()->forget('usuario');

            return redirect('/login')->with('error', 'Tu sesión expiró, vuelve a iniciar sesión.');
        }

        $items = array_map(
            fn ($item) => ['id' => $item['id'], 'cantidad' => $item['cantidad']],
            array_values($carrito)
        );

        try {
            $this->pedidos->crear($usuario, $items);
        } catch (ValidationException $e) {
            return redirect('/carrito')->with('error', collect($e->errors())->flatten()->first());
        }

        session()->forget('carrito');

        return redirect('/pedidos')->with('success', 'Pedido creado exitosamente');
    }

    public function index()
    {
        if (! session('usuario')) {
            return redirect('/login');
        }

        $pedidos = Pedido::with('detalles.producto')
            ->where('user_id', session('usuario')['id'])
            ->latest()
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function show($id)
    {
        if (! session('usuario')) {
            return redirect('/login');
        }

        $pedido = Pedido::with('detalles.producto')
            ->where('user_id', session('usuario')['id'])
            ->find($id);

        return view('pedidos.detalle', compact('pedido'));
    }

    public function cancelar($id)
    {
        if (! session('usuario')) {
            return redirect('/login');
        }

        $pedido = Pedido::where('user_id', session('usuario')['id'])->find($id);

        if (! $pedido) {
            return redirect('/pedidos')->with('error', 'Pedido no encontrado.');
        }

        try {
            $this->pedidos->cancelar($pedido);
        } catch (ValidationException $e) {
            return redirect('/pedidos')->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect('/pedidos')->with('success', 'Pedido cancelado');
    }
}
