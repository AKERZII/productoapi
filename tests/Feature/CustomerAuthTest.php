<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_customer_can_register_with_hashed_password(): void
    {
        $this->post('/registro', [
            'nombre' => 'Ana',
            'apellido' => 'López',
            'email' => 'ana@example.com',
            'telefono' => '3311112222',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/login');

        $usuario = User::where('email', 'ana@example.com')->firstOrFail();
        $this->assertSame('Ana', $usuario->nombre);
        $this->assertNotSame('secret123', $usuario->password);
        $this->assertTrue(Hash::check('secret123', $usuario->password));
    }

    public function test_registration_validates_unique_email_and_confirmation(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $this->post('/registro', [
            'nombre' => 'Ana',
            'apellido' => 'López',
            'email' => 'ana@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'otra-cosa',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_customer_can_login_and_logout(): void
    {
        $usuario = User::factory()->create(['email' => 'ana@example.com', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'ana@example.com', 'password' => 'secret123'])
            ->assertRedirect('/')
            ->assertSessionHas('usuario', fn ($u) => $u['id'] === $usuario->id);

        $this->post('/logout')->assertRedirect('/');
        $this->assertNull(session('usuario'));
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create(['email' => 'ana@example.com', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'ana@example.com', 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
        $this->assertNull(session('usuario'));
    }

    public function test_profile_requires_session_and_shows_customer_data(): void
    {
        $this->get('/perfil')->assertRedirect('/login');

        $usuario = User::factory()->create(['nombre' => 'Ana', 'apellido' => 'López', 'email' => 'ana@example.com']);

        $this->withSession(['usuario' => $usuario->only(['id', 'nombre', 'apellido', 'email', 'telefono'])])
            ->get('/perfil')
            ->assertOk()
            ->assertSee('Ana López')
            ->assertSee('ana@example.com');
    }
}
