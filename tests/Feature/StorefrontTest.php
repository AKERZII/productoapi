<?php

namespace Tests\Feature;

use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_public_pages_render_successfully(): void
    {
        $producto = Producto::factory()->create();

        foreach (['/', '/nosotros', '/catalogo', "/catalogo/{$producto->id}", '/contacto', '/carrito', '/login', '/registro'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_and_catalog_show_products(): void
    {
        $producto = Producto::factory()->create(['nombre' => 'Lavado de prueba', 'existencia' => 5]);

        $this->get('/')->assertOk()->assertSee('Lavado de prueba');
        $this->get('/catalogo')->assertOk()->assertSee('Lavado de prueba')->assertSee('Ver detalle');
        $this->get("/catalogo/{$producto->id}")->assertOk()->assertSee('Lavado de prueba')->assertSee('Agregar al carrito');
    }

    public function test_unknown_product_shows_an_error(): void
    {
        $this->get('/catalogo/9999')->assertOk()->assertSee('Producto no encontrado');
    }

    public function test_seeded_catalog_has_services_with_images(): void
    {
        $this->seed();

        $this->get('/catalogo')
            ->assertOk()
            ->assertSee('Lavado de ropa por kilo')
            ->assertSee('Servicio Express')
            ->assertSee('/images/servicios/express-1.jpg');
    }
}
