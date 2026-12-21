<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Services\PedidoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function sesionDe(User $usuario): array
    {
        return ['usuario' => $usuario->only(['id', 'nombre', 'apellido', 'email', 'telefono'])];
    }

    private function carritoDe(array $items): array
    {
        $carrito = [];
        foreach ($items as [$producto, $cantidad, $precioFalso]) {
            $carrito[$producto->id] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $precioFalso,
                'imagen' => $producto->imagen1,
                'cantidad' => $cantidad,
            ];
        }

        return $carrito;
    }

    public function test_guest_cannot_create_orders(): void
    {
        $this->post('/pedidos/crear')->assertRedirect('/login');
        $this->get('/pedidos')->assertRedirect('/login');
        $this->get('/pedidos/1')->assertRedirect('/login');
        $this->post('/pedidos/1/cancelar')->assertRedirect('/login');
    }

    public function test_customer_can_checkout_with_server_side_prices(): void
    {
        $usuario = User::factory()->create();
        $lavado = Producto::factory()->create(['precio' => 50, 'existencia' => 10]);
        $planchado = Producto::factory()->create(['precio' => 30, 'existencia' => 5]);
        $carrito = $this->carritoDe([[$lavado, 2, 0.01], [$planchado, 1, 0.0]]);

        $this->withSession($this->sesionDe($usuario) + ['carrito' => $carrito])
            ->post('/pedidos/crear')
            ->assertRedirect('/pedidos')
            ->assertSessionHas('success');

        $pedido = Pedido::with('detalles')->firstOrFail();
        $this->assertSame($usuario->id, $pedido->user_id);
        $this->assertSame('pendiente', $pedido->estado);
        $this->assertEquals(130.0, (float) $pedido->total);
        $this->assertCount(2, $pedido->detalles);
        $this->assertEquals(100.0, (float) $pedido->detalles->firstWhere('producto_id', $lavado->id)->subtotal);
        $this->assertSame(8, $lavado->fresh()->existencia);
        $this->assertSame(4, $planchado->fresh()->existencia);
        $this->assertArrayNotHasKey('carrito', session()->all());
    }

    public function test_checkout_fails_when_stock_is_insufficient_and_keeps_cart(): void
    {
        $usuario = User::factory()->create();
        $producto = Producto::factory()->create(['precio' => 50, 'existencia' => 2]);
        $carrito = $this->carritoDe([[$producto, 3, 50]]);

        $this->withSession($this->sesionDe($usuario) + ['carrito' => $carrito])
            ->post('/pedidos/crear')
            ->assertRedirect('/carrito')
            ->assertSessionHas('error');

        $this->assertSame(0, Pedido::count());
        $this->assertSame(2, $producto->fresh()->existencia);
        $this->assertNotEmpty(session('carrito'));
    }

    public function test_customer_lists_and_views_only_their_own_orders(): void
    {
        $ana = User::factory()->create();
        $luis = User::factory()->create();
        $producto = Producto::factory()->create(['nombre' => 'Limpieza en seco', 'precio' => 120, 'existencia' => 5]);

        $pedido = app(PedidoService::class)->crear($ana, [['id' => $producto->id, 'cantidad' => 1]]);

        $this->withSession($this->sesionDe($ana))
            ->get('/pedidos')
            ->assertOk()
            ->assertSee('#'.$pedido->id)
            ->assertSee('120.00');

        $this->withSession($this->sesionDe($ana))
            ->get("/pedidos/{$pedido->id}")
            ->assertOk()
            ->assertSee('Limpieza en seco')
            ->assertSee('Pendiente');

        $this->withSession($this->sesionDe($luis))
            ->get("/pedidos/{$pedido->id}")
            ->assertOk()
            ->assertSee('Pedido no encontrado');

        $this->withSession($this->sesionDe($luis))
            ->post("/pedidos/{$pedido->id}/cancelar")
            ->assertRedirect('/pedidos')
            ->assertSessionHas('error');

        $this->assertSame('pendiente', $pedido->fresh()->estado);
    }

    public function test_cancelling_a_pending_order_restores_stock(): void
    {
        $usuario = User::factory()->create();
        $producto = Producto::factory()->create(['precio' => 45, 'existencia' => 10]);
        $pedido = app(PedidoService::class)->crear($usuario, [['id' => $producto->id, 'cantidad' => 3]]);
        $this->assertSame(7, $producto->fresh()->existencia);

        $this->withSession($this->sesionDe($usuario))
            ->post("/pedidos/{$pedido->id}/cancelar")
            ->assertRedirect('/pedidos')
            ->assertSessionHas('success');

        $this->assertSame('cancelado', $pedido->fresh()->estado);
        $this->assertSame(10, $producto->fresh()->existencia);

        $this->withSession($this->sesionDe($usuario))
            ->post("/pedidos/{$pedido->id}/cancelar")
            ->assertSessionHas('error');
        $this->assertSame(10, $producto->fresh()->existencia);
    }
}
