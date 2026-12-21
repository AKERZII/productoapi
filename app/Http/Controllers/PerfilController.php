<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;

class PerfilController extends Controller
{
    public function index()
    {
        if (! session('usuario')) {
            return redirect('/login');
        }

        $usuario = User::find(session('usuario')['id']);

        if (! $usuario) {
            session()->forget('usuario');

            return redirect('/login');
        }

        $totalPedidos = Pedido::where('user_id', $usuario->id)->count();

        return view('perfil', compact('usuario', 'totalPedidos'));
    }
}
