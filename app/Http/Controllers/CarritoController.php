<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session('carrito', []);
        return view('carrito', compact('carrito'));
    }

    public function agregar(Request $request)
    {
        $carrito = session('carrito', []);
        $id      = $request->id;

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] += (int) $request->cantidad;
        } else {
            $carrito[$id] = [
                'id'       => $id,
                'nombre'   => $request->nombre,
                'precio'   => (float) $request->precio,
                'imagen'   => $request->imagen,
                'cantidad' => (int) $request->cantidad,
            ];
        }

        session(['carrito' => $carrito]);
        return redirect('/carrito')->with('success', 'Servicio agregado al carrito');
    }

    public function actualizar(Request $request)
    {
        $carrito = session('carrito', []);
        $id      = $request->id;

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad'] = max(1, (int) $request->cantidad);
            session(['carrito' => $carrito]);
        }

        return redirect('/carrito');
    }

    public function eliminar(Request $request)
    {
        $carrito = session('carrito', []);
        unset($carrito[$request->id]);
        session(['carrito' => $carrito]);
        return redirect('/carrito')->with('success', 'Servicio eliminado del carrito');
    }

    public function vaciar()
    {
        session()->forget('carrito');
        return redirect('/carrito')->with('success', 'Carrito vaciado');
    }
}