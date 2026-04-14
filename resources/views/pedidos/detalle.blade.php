@extends('layouts.app')
@section('title', 'Detalle de Pedido — Tintorería Elegante')
@section('content')

<div class="container py-5">
    @if(!$pedido)
        <div class="alert alert-danger">Pedido no encontrado</div>
    @else
        <h2 class="section-title mb-4">Pedido #{{ $pedido['id'] }}</h2>
        <div class="row g-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Servicio</th>
                                    <th>Precio unitario</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pedido['detalles'] as $detalle)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if(!empty($detalle['producto']['imagen1']))
                                                <img src="{{ $detalle['producto']['imagen1'] }}" width="45" height="45" style="object-fit:cover" class="rounded">
                                            @endif
                                            {{ $detalle['producto']['nombre'] }}
                                        </div>
                                    </td>
                                    <td>${{ number_format($detalle['precio_unitario'], 2) }}</td>
                                    <td>{{ $detalle['cantidad'] }}</td>
                                    <td>${{ number_format($detalle['subtotal'], 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">
                    <h5>Resumen</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Estado:</span>
                        @if($pedido['estado'] === 'pendiente')
                            <span class="badge bg-warning text-dark">Pendiente</span>
                        @elseif($pedido['estado'] === 'pagado')
                            <span class="badge bg-success">Pagado</span>
                        @else
                            <span class="badge bg-danger">Cancelado</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Fecha:</span>
                        <span>{{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span class="precio">${{ number_format($pedido['total'], 2) }}</span>
                    </div>
                    @if($pedido['estado'] === 'pendiente')
                        <form action="/pedidos/{{ $pedido['id'] }}/cancelar" method="POST" class="mt-3">
                            @csrf
                            <button class="btn btn-outline-danger w-100" onclick="return confirm('¿Cancelar pedido?')">Cancelar pedido</button>
                        </form>
                    @endif
                    <a href="/pedidos" class="btn btn-outline-secondary w-100 mt-2">← Mis pedidos</a>
                </div>
            </div>
        </div>
    @endif
</div>

@endsection