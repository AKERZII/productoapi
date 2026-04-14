@extends('layouts.app')
@section('title', 'Carrito — Tintorería Elegante')
@section('content')

<div class="container py-5">
    <h2 class="section-title mb-4">🛒 Mi Carrito</h2>

    @if(empty($carrito))
        <div class="text-center py-5">
            <div class="fs-1">🛒</div>
            <h4>Tu carrito está vacío</h4>
            <p class="text-muted">Agrega servicios desde el catálogo</p>
            <a href="/catalogo" class="btn btn-primary">Ver Catálogo</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Servicio</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($carrito as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $item['imagen'] }}" width="50" height="50" style="object-fit:cover;" class="rounded">
                                            <span>{{ $item['nombre'] }}</span>
                                        </div>
                                    </td>
                                    <td>${{ number_format($item['precio'], 2) }}</td>
                                    <td>
                                        <form action="/carrito/actualizar" method="POST" class="d-flex gap-1">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                                            <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="form-control form-control-sm" style="width:65px;">
                                            <button class="btn btn-outline-secondary btn-sm">✓</button>
                                        </form>
                                    </td>
                                    <td>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                                    <td>
                                        <form action="/carrito/eliminar" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item['id'] }}">
                                            <button class="btn btn-outline-danger btn-sm">✕</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <form action="/carrito/vaciar" method="POST" class="mt-3">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">🗑 Vaciar carrito</button>
                </form>
            </div>

            <div class="col-md-4">
                <div class="card p-4">
                    <h5 class="mb-3">Resumen del pedido</h5>
                    @php $total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito)); @endphp
                    <div class="d-flex justify-content-between mb-2">
                        <span>Servicios ({{ count($carrito) }})</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total</span>
                        <span class="precio">${{ number_format($total, 2) }}</span>
                    </div>
                    @if(session('usuario'))
                        <form action="/pedidos/crear" method="POST">
                            @csrf
                            <button class="btn btn-dorado w-100 btn-lg">Realizar Pedido</button>
                        </form>
                    @else
                        <a href="/login" class="btn btn-primary w-100">Iniciar sesión para pedir</a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

@endsection