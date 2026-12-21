<?php

namespace Tests\Feature;

use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_cart_uses_server_side_product_data(): void
    {
        $producto = Producto::factory()->create(['precio' => 45, 'existencia' => 10]);

        $this->post('/carrito/agregar', [
            'id' => $producto->id,
            'nombre' => 'Precio hackeado',
            'precio' => 0.01,
            'imagen' => 'https://evil.test/x.jpg',
            'cantidad' => 2,
        ])->assertRedirect('/carrito');

        $item = session('carrito')[$producto->id] ?? null;

        $this->assertNotNull($item);
        $this->assertSame($producto->nombre, $item['nombre']);
        $this->assertEquals(45.0, $item['precio']);
        $this->assertSame(2, $item['cantidad']);
        $this->assertSame($producto->imagen1, $item['imagen']);
    }

    public function test_cart_rejects_quantities_over_stock(): void
    {
        $producto = Producto::factory()->create(['existencia' => 3]);

        $this->post('/carrito/agregar', ['id' => $producto->id, 'cantidad' => 4])
            ->assertRedirect('/catalogo/'.$producto->id)
            ->assertSessionHas('error');

        $this->assertNull(session('carrito'));
    }

    public function test_adding_the_same_product_accumulates_quantity(): void
    {
        $producto = Producto::factory()->create(['existencia' => 5]);

        $this->post('/carrito/agregar', ['id' => $producto->id, 'cantidad' => 2]);
        $this->post('/carrito/agregar', ['id' => $producto->id, 'cantidad' => 1])->assertRedirect('/carrito');

        $this->assertSame(3, session('carrito')[$producto->id]['cantidad']);

        $this->post('/carrito/agregar', ['id' => $producto->id, 'cantidad' => 3])->assertSessionHas('error');
        $this->assertSame(3, session('carrito')[$producto->id]['cantidad']);
    }

    public function test_cart_can_update_remove_and_clear_items(): void
    {
        $producto = Producto::factory()->create(['existencia' => 4]);
        $carrito = [$producto->id => [
            'id' => $producto->id, 'nombre' => $producto->nombre, 'precio' => (float) $producto->precio,
            'imagen' => $producto->imagen1, 'cantidad' => 1,
        ]];

        $this->withSession(['carrito' => $carrito])
            ->post('/carrito/actualizar', ['id' => $producto->id, 'cantidad' => 9])
            ->assertSessionHas('error');
        $this->assertSame(4, session('carrito')[$producto->id]['cantidad']);

        $this->withSession(['carrito' => $carrito])
            ->post('/carrito/actualizar', ['id' => $producto->id, 'cantidad' => 2])
            ->assertSessionHas('success');
        $this->assertSame(2, session('carrito')[$producto->id]['cantidad']);

        $this->withSession(['carrito' => $carrito])
            ->post('/carrito/eliminar', ['id' => $producto->id]);
        $this->assertArrayNotHasKey($producto->id, session('carrito', []));

        $this->withSession(['carrito' => $carrito])->post('/carrito/vaciar');
        $this->assertArrayNotHasKey('carrito', session()->all());
    }
}
