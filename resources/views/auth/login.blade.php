@extends('layouts.app')
@section('title', 'Iniciar sesión — One Tap Laundry')
@section('content')

<div class="auth-split">
    <aside class="auth-aside">
        <div>
            <span class="eyebrow">Tu cuenta</span>
            <h2>Tu ropa lista y tus pedidos en un solo lugar.</h2>
            <p>Entra para confirmar tu carrito, revisar el historial de pedidos y cancelar lo que todavía no se ha lavado.</p>
        </div>
        <span class="auth-aside-foot">One Tap Laundry · Guadalajara</span>
    </aside>

    <div class="auth-main">
        <div class="auth-card">
            <span class="eyebrow">Iniciar sesión</span>
            <h1>Bienvenido de nuevo</h1>
            <p>Usa el correo con el que creaste tu cuenta.</p>

            @if($errors->any())
                <div class="alert alert-danger" style="margin-top: 18px;">{{ $errors->first() }}</div>
            @endif

            <form action="/login" method="POST" style="margin-top: 24px;">
                @csrf
                <div class="field">
                    <label class="label" for="email">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autocomplete="email">
                </div>
                <div class="field">
                    <label class="label" for="password">Contraseña</label>
                    <input id="password" type="password" name="password" class="input" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-ink btn-lg w-100">Entrar</button>
            </form>

            <p class="auth-alt">¿No tienes cuenta? <a href="/registro">Regístrate aquí</a></p>
        </div>
    </div>
</div>

@endsection
