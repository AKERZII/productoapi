<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoService
{
    /**
     * Crea un pedido dentro de una transacción: consolida cantidades, valida
     * existencia, calcula los importes en el servidor y descuenta stock.
     *
     * @param  array<int, array{id: int|string, cantidad: int|string}>  $items
     *
     * @throws ValidationException
     */
    public function crear(User $usuario, array $items): Pedido
    {
        return DB::transaction(function () use ($usuario, $items) {
            $cantidades = [];

            foreach ($items as $item) {
                $id = (int) ($item['id'] ?? 0);
                $cantidad = (int) ($item['cantidad'] ?? 0);

                if ($id <= 0 || $cantidad <= 0) {
                    throw ValidationException::withMessages([
                        'productos' => 'Cada producto debe tener un id válido y una cantidad mayor a cero.',
                    ]);
                }

                $cantidades[$id] = ($cantidades[$id] ?? 0) + $cantidad;
            }

            if ($cantidades === []) {
                throw ValidationException::withMessages([
                    'productos' => 'El pedido debe incluir al menos un producto.',
                ]);
            }

            $productos = Producto::whereIn('id', array_keys($cantidades))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($productos->count() !== count($cantidades)) {
                throw ValidationException::withMessages([
                    'productos' => 'Uno o más productos no existen.',
                ]);
            }

            $total = 0.0;
            $lineas = [];

            foreach ($cantidades as $id => $cantidad) {
                $producto = $productos[$id];

                if ($producto->existencia < $cantidad) {
                    throw ValidationException::withMessages([
                        'productos' => "No hay existencia suficiente para {$producto->nombre} (disponible: {$producto->existencia}).",
                    ]);
                }

                $subtotal = round((float) $producto->precio * $cantidad, 2);
                $total += $subtotal;

                $lineas[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotal,
                ];
            }

            $pedido = Pedido::create([
                'user_id' => $usuario->id,
                'total' => round($total, 2),
                'estado' => 'pendiente',
            ]);

            $pedido->detalles()->createMany($lineas);

            foreach ($cantidades as $id => $cantidad) {
                Producto::whereKey($id)->decrement('existencia', $cantidad);
            }

            return $pedido->load('detalles.producto');
        });
    }

    /**
     * Cancela un pedido pendiente y devuelve las unidades al inventario.
     *
     * @throws ValidationException
     */
    public function cancelar(Pedido $pedido): Pedido
    {
        return DB::transaction(function () use ($pedido) {
            $pedido = Pedido::whereKey($pedido->id)->lockForUpdate()->firstOrFail();

            if ($pedido->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'estado' => 'Solo se pueden cancelar pedidos pendientes.',
                ]);
            }

            $pedido->load('detalles');

            foreach ($pedido->detalles as $detalle) {
                Producto::whereKey($detalle->producto_id)->increment('existencia', $detalle->cantidad);
            }

            $pedido->update(['estado' => 'cancelado']);

            return $pedido->load('detalles.producto');
        });
    }
}
