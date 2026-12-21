<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function loginApi(User $usuario): string
    {
        return $this->postJson('/api/auth/login', [
            'email' => $usuario->email,
            'password' => 'secret123',
        ])->assertOk()->json('token');
    }

    private function auth(string $token): array
    {
        return ['Authorization' => 'Bearer '.$token, 'Accept' => 'application/json'];
    }

    public function test_catalog_endpoints_are_public(): void
    {
        $producto = Producto::factory()->create(['nombre' => 'Servicio API', 'precio' => 99.50]);

        $this->getJson('/api/productos')
            ->assertOk()
            ->assertJsonPath('data.0.id', $producto->id)
            ->assertJsonPath('data.0.nombre', 'Servicio API');

        $this->getJson("/api/productos/{$producto->id}")
            ->assertOk()
            ->assertJsonPath('data.precio', '99.50');

        $this->getJson('/api/productos/9999')->assertNotFound();
        $this->getJson('/api/no-existe')->assertNotFound()->assertJsonPath('message', 'Ruta no encontrada.');
    }

    public function test_user_can_register_and_login_to_obtain_a_token(): void
    {
        $this->postJson('/api/auth/registro', [
            'nombre' => 'Ana',
            'apellido' => 'López',
            'email' => 'ana@example.com',
            'telefono' => '3311112222',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertCreated()->assertJsonPath('data.email', 'ana@example.com');

        $token = $this->postJson('/api/auth/login', [
            'email' => 'ana@example.com',
            'password' => 'secret123',
        ])->assertOk()->assertJsonStructure(['token', 'data' => ['id', 'nombre', 'email']])->json('token');

        $this->assertSame(64, strlen($token));

        $registro = ApiToken::firstOrFail();
        $this->assertSame(hash('sha256', $token), $registro->token_hash);
        $this->assertNotSame($token, $registro->token_hash);
    }

    public function test_invalid_login_and_missing_token_are_rejected(): void
    {
        $usuario = User::factory()->create(['password' => 'secret123']);

        $this->postJson('/api/auth/login', ['email' => $usuario->email, 'password' => 'mala'])
            ->assertUnauthorized();

        $this->getJson("/api/usuarios/{$usuario->id}/pedidos")->assertUnauthorized();
        $this->getJson("/api/usuarios/{$usuario->id}/pedidos", $this->auth('token-inventado'))->assertUnauthorized();
    }

    public function test_expired_tokens_are_rejected(): void
    {
        $usuario = User::factory()->create();
        $token = $usuario->issueApiToken('test', -1);

        $this->getJson("/api/usuarios/{$usuario->id}/pedidos", $this->auth($token))->assertUnauthorized();
    }

    public function test_full_order_flow_through_the_api(): void
    {
        $usuario = User::factory()->create(['password' => 'secret123']);
        $token = $this->loginApi($usuario);
        $lavado = Producto::factory()->create(['nombre' => 'Lavado', 'precio' => 45, 'existencia' => 10]);
        $traje = Producto::factory()->create(['nombre' => 'Traje', 'precio' => 180, 'existencia' => 3]);

        $crear = $this->postJson("/api/usuarios/{$usuario->id}/pedidos", [
            'productos' => [
                ['id' => $lavado->id, 'cantidad' => 2, 'precio' => 0.01],
                ['id' => $traje->id, 'cantidad' => 1],
            ],
        ], $this->auth($token));

        $crear->assertCreated()
            ->assertJsonPath('data.estado', 'pendiente')
            ->assertJsonPath('data.total', '270.00')
            ->assertJsonCount(2, 'data.detalles');

        $pedidoId = $crear->json('data.id');
        $this->assertSame(8, $lavado->fresh()->existencia);
        $this->assertSame(2, $traje->fresh()->existencia);

        $this->getJson("/api/usuarios/{$usuario->id}/pedidos", $this->auth($token))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $pedidoId);

        $this->getJson("/api/usuarios/{$usuario->id}/pedidos/{$pedidoId}", $this->auth($token))
            ->assertOk()
            ->assertJsonPath('data.detalles.0.producto.nombre', 'Lavado');

        $this->putJson("/api/usuarios/{$usuario->id}/pedidos/{$pedidoId}/cancelar", [], $this->auth($token))
            ->assertOk()
            ->assertJsonPath('data.estado', 'cancelado');

        $this->assertSame(10, $lavado->fresh()->existencia);
        $this->assertSame(3, $traje->fresh()->existencia);

        $this->putJson("/api/usuarios/{$usuario->id}/pedidos/{$pedidoId}/cancelar", [], $this->auth($token))
            ->assertStatus(422);
    }

    public function test_insufficient_stock_returns_validation_error_without_side_effects(): void
    {
        $usuario = User::factory()->create(['password' => 'secret123']);
        $token = $this->loginApi($usuario);
        $producto = Producto::factory()->create(['existencia' => 2]);

        $this->postJson("/api/usuarios/{$usuario->id}/pedidos", [
            'productos' => [['id' => $producto->id, 'cantidad' => 3]],
        ], $this->auth($token))->assertStatus(422)->assertJsonStructure(['message', 'errors']);

        $this->assertSame(0, Pedido::count());
        $this->assertSame(2, $producto->fresh()->existencia);
    }

    public function test_users_cannot_access_orders_of_another_user(): void
    {
        $ana = User::factory()->create(['password' => 'secret123']);
        $luis = User::factory()->create(['password' => 'secret123']);
        $tokenLuis = $this->loginApi($luis);
        $producto = Producto::factory()->create(['precio' => 50, 'existencia' => 5]);

        $pedidoId = $this->postJson("/api/usuarios/{$ana->id}/pedidos", [
            'productos' => [['id' => $producto->id, 'cantidad' => 1]],
        ], $this->auth($ana->issueApiToken()))->assertCreated()->json('data.id');

        $this->getJson("/api/usuarios/{$ana->id}/pedidos", $this->auth($tokenLuis))->assertForbidden();
        $this->postJson("/api/usuarios/{$ana->id}/pedidos", [
            'productos' => [['id' => $producto->id, 'cantidad' => 1]],
        ], $this->auth($tokenLuis))->assertForbidden();
        $this->getJson("/api/usuarios/{$ana->id}/pedidos/{$pedidoId}", $this->auth($tokenLuis))->assertForbidden();
        $this->putJson("/api/usuarios/{$ana->id}/pedidos/{$pedidoId}/cancelar", [], $this->auth($tokenLuis))->assertForbidden();

        $this->assertSame('pendiente', Pedido::findOrFail($pedidoId)->estado);
    }

    public function test_logout_revokes_the_current_token(): void
    {
        $usuario = User::factory()->create(['password' => 'secret123']);
        $token = $this->loginApi($usuario);

        $this->postJson('/api/auth/logout', [], $this->auth($token))->assertOk();

        $this->getJson("/api/usuarios/{$usuario->id}/pedidos", $this->auth($token))->assertUnauthorized();
        $this->assertSame(0, ApiToken::count());
    }
}
