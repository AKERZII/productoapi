<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class PaginaController extends Controller
{
    public function inicio()
    {
        $productos = Producto::orderBy('id')->take(3)->get();

        return view('inicio', compact('productos'));
    }

    public function nosotros()
    {
        return view('nosotros');
    }

    public function catalogo()
    {
        $productos = Producto::orderBy('id')->get();

        return view('catalogo', compact('productos'));
    }

    public function detalle($id)
    {
        $producto = Producto::find($id);

        if (! $producto) {
            return view('detalle', ['error' => 'Producto no encontrado.']);
        }

        $relacionados = Producto::where('id', '!=', $producto->id)
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('detalle', compact('producto', 'relacionados'));
    }

    public function contacto()
    {
        return view('contacto');
    }
}
