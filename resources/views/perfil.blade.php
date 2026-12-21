@extends('layouts.app')
@section('title', 'Mi Perfil — Tintorería Elegante')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:64px;height:64px;background:var(--azul);font-size:1.4rem;">
                        {{ strtoupper(mb_substr($usuario->nombre, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="mb-0">{{ $usuario->nombreCompleto() }}</h3>
                        <small class="text-muted">Cliente desde {{ $usuario->created_at?->format('d/m/Y') }}</small>
                    </div>
                </div>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Correo electrónico</span>
                        <strong>{{ $usuario->email }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Teléfono</span>
                        <strong>{{ $usuario->telefono ?: 'Sin registrar' }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Pedidos realizados</span>
                        <strong>{{ $totalPedidos }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Consumo total</span>
                        <strong>${{ number_format($totalPedidos ? $usuario->pedidos()->sum('total') : 0, 2) }}</strong>
                    </li>
                </ul>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="/pedidos" class="btn btn-primary">Ver mis pedidos</a>
                    <a href="/catalogo" class="btn btn-outline-secondary">Ir al catálogo</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
