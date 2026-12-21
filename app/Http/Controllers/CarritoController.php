<?php

namespace App\Http\Controllers;

use App\Models\Producto;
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
        $validated = $request->validate([
            'id' => 'required|integer|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = Producto::findOrFail($validated['id']);
        $carrito = session('carrito', []);
        $cantidadActual = $carrito[$producto->id]['cantidad'] ?? 0;
        $nuevaCantidad = $cantidadActual + (int) $validated['cantidad'];

        if ($producto->existencia < 1) {
            return redirect('/catalogo/'.$producto->id)
                ->with('error', "{$producto->nombre} no tiene disponibilidad.");
        }

        if ($nuevaCantidad > $producto->existencia) {
            return redirect('/catalogo/'.$producto->id)
                ->with('error', "Solo hay {$producto->existencia} disponibles para {$producto->nombre}.");
        }

        // El precio, nombre e imagen siempre se toman del servidor, nunca del formulario.
        $carrito[$producto->id] = [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => (float) $producto->precio,
            'imagen' => $producto->imagen1,
            'cantidad' => $nuevaCantidad,
        ];

        session(['carrito' => $carrito]);

        return redirect('/carrito')->with('success', 'Servicio agregado al carrito');
    }

    public function actualizar(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'cantidad' => 'required|integer|min:1',
        ]);

        $carrito = session('carrito', []);
        $id = (int) $validated['id'];
        $producto = Producto::find($id);

        if (! isset($carrito[$id]) || ! $producto) {
            return redirect('/carrito')->with('error', 'El servicio ya no está disponible.');
        }

        $cantidad = min((int) $validated['cantidad'], max(1, $producto->existencia));
        $carrito[$id]['cantidad'] = $cantidad;

        if ($producto->existencia < 1) {
            unset($carrito[$id]);
            session(['carrito' => $carrito]);

            return redirect('/carrito')->with('error', "{$producto->nombre} ya no tiene disponibilidad.");
        }

        session(['carrito' => $carrito]);

        if ($cantidad < (int) $validated['cantidad']) {
            return redirect('/carrito')->with('error', "Solo hay {$producto->existencia} disponibles para {$producto->nombre}.");
        }

        return redirect('/carrito')->with('success', 'Cantidad actualizada');
    }

    public function eliminar(Request $request)
    {
        $carrito = session('carrito', []);
        unset($carrito[(int) $request->id]);
        session(['carrito' => $carrito]);

        return redirect('/carrito')->with('success', 'Servicio eliminado del carrito');
    }

    public function vaciar()
    {
        session()->forget('carrito');

        return redirect('/carrito')->with('success', 'Carrito vaciado');
    }
}
