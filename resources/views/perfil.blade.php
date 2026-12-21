@extends('layouts.app')
@section('title', 'Mi perfil — One Tap Laundry')
@section('content')

<section class="page-head">
    <div class="wrap">
        <span class="eyebrow">Mi cuenta</span>
        <h1>Mi perfil</h1>
    </div>
</section>

<section class="section">
    <div class="wrap profile-grid">
        <aside class="panel">
            <div class="panel-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar">{{ strtoupper(mb_substr($usuario->nombre, 0, 1)) }}</div>
                    <div>
                        <h2 style="font-size: 22px;">{{ $usuario->nombreCompleto() }}</h2>
                        <span class="field-hint">Cliente desde {{ $usuario->created_at?->format('d/m/Y') }}</span>
                    </div>
                </div>
                <hr class="rule">
                <div class="d-flex flex-column gap-2">
                    <a href="/pedidos" class="btn btn-ink w-100">Ver mis pedidos</a>
                    <a href="/catalogo" class="btn btn-line w-100">Ir al catálogo</a>
                </div>
            </div>
        </aside>

        <div class="panel">
            <div class="panel-body">
                <h2 style="font-size: 22px;">Datos y actividad</h2>
                <ul class="profile-list" style="margin-top: 12px;">
                    <li>
                        <span>Correo electrónico</span>
                        <strong>{{ $usuario->email }}</strong>
                    </li>
                    <li>
                        <span>Teléfono</span>
                        <strong>{{ $usuario->telefono ?: 'Sin registrar' }}</strong>
                    </li>
                    <li>
                        <span>Pedidos realizados</span>
                        <strong>{{ $totalPedidos }}</strong>
                    </li>
                    <li>
                        <span>Consumo total</span>
                        <strong>${{ number_format($totalPedidos ? $usuario->pedidos()->sum('total') : 0, 2) }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
