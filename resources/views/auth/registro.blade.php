@extends('layouts.app')
@section('title', 'Crear cuenta — One Tap Laundry')
@section('content')

<div class="auth-split">
    <aside class="auth-aside">
        <div>
            <span class="eyebrow">Crear cuenta</span>
            <h2>Pide tu lavado en línea en un par de minutos.</h2>
            <p>Con tu cuenta puedes guardar tu carrito, confirmar pedidos y ver el estado de cada servicio.</p>
        </div>
        <span class="auth-aside-foot">One Tap Laundry · Guadalajara</span>
    </aside>

    <div class="auth-main">
        <div class="auth-card">
            <span class="eyebrow">Registro</span>
            <h1>Crea tu cuenta</h1>
            <p>Solo necesitamos tus datos de contacto.</p>

            @if($errors->any())
                <div class="alert alert-danger" style="margin-top: 18px;">
                    @foreach($errors->all() as $e)
                        <div>{{ $e }}</div>
                    @endforeach
                </div>
            @endif

            <form action="/registro" method="POST" style="margin-top: 22px;">
                @csrf
                <div class="row g-3">
                    <div class="col-6">
                        <div class="field">
                            <label class="label" for="nombre">Nombre</label>
                            <input id="nombre" type="text" name="nombre" class="input" value="{{ old('nombre') }}" required autocomplete="given-name">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="field">
                            <label class="label" for="apellido">Apellido</label>
                            <input id="apellido" type="text" name="apellido" class="input" value="{{ old('apellido') }}" required autocomplete="family-name">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="field" style="margin-bottom: 0;">
                            <label class="label" for="email">Correo electrónico</label>
                            <input id="email" type="email" name="email" class="input" value="{{ old('email') }}" required autocomplete="email">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="field" style="margin-bottom: 0;">
                            <label class="label" for="telefono">Teléfono</label>
                            <input id="telefono" type="tel" name="telefono" class="input" value="{{ old('telefono') }}" autocomplete="tel">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field" style="margin-bottom: 0;">
                            <label class="label" for="password">Contraseña</label>
                            <input id="password" type="password" name="password" class="input" required autocomplete="new-password">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field" style="margin-bottom: 0;">
                            <label class="label" for="password_confirmation">Confirmar contraseña</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-ink btn-lg w-100" style="margin-top: 20px;">Crear cuenta</button>
            </form>

            <p class="auth-alt">¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
        </div>
    </div>
</div>

@endsection
