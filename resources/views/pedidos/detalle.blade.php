@extends('layouts.app')
@section('title', isset($pedido['id']) ? 'Pedido #'.$pedido['id'].' — One Tap Laundry' : 'Detalle del pedido')
@section('content')

<div class="wrap">
    <nav class="crumbs" aria-label="Ruta">
        <a href="/">Inicio</a>
        <span class="sep">/</span>
        <a href="/pedidos">Mis pedidos</a>
        <span class="sep">/</span>
        <span>Pedido #{{ $pedido['id'] ?? '' }}</span>
    </nav>
</div>

<section class="section" style="padding-top: 30px;">
    <div class="wrap">
        @if(!$pedido)
            <div class="empty-state">
                <h2>Pedido no encontrado</h2>
                <p>Puede que el pedido ya no exista o no pertenezca a tu cuenta.</p>
                <a href="/pedidos" class="btn btn-ink">Volver a mis pedidos</a>
            </div>
        @else
            <div class="section-head" style="margin-bottom: 24px;">
                <div>
                    <span class="eyebrow">Pedido #{{ $pedido['id'] }}</span>
                    <h1 style="font-size: clamp(1.9rem, 3.4vw, 2.7rem); margin-top: 10px;">Detalle del pedido</h1>
                </div>
                @if($pedido['estado'] === 'pendiente')
                    <span class="badge-soft badge-pending">Pendiente</span>
                @elseif($pedido['estado'] === 'pagado')
                    <span class="badge-soft badge-paid">Pagado</span>
                @else
                    <span class="badge-soft badge-cancelled">Cancelado</span>
                @endif
            </div>

            <div class="cart-layout">
                <div class="panel">
                    <div class="table-responsive">
                        <table class="table-clean">
                            <thead>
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
                                            <div class="item-cell">
                                                @if(!empty($detalle['producto']['imagen1']))
                                                    <img src="{{ $detalle['producto']['imagen1'] }}" alt="" class="item-thumb">
                                                @endif
                                                <span class="item-name">{{ $detalle['producto']['nombre'] }}</span>
                                            </div>
                                        </td>
                                        <td>${{ number_format($detalle['precio_unitario'], 2) }}</td>
                                        <td>{{ $detalle['cantidad'] }}</td>
                                        <td><strong>${{ number_format($detalle['subtotal'], 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <aside class="summary-card">
                    <h2 style="font-size: 22px;">Resumen</h2>
                    <div style="margin-top: 12px;">
                        <div class="summary-row">
                            <span>Fecha</span>
                            <span>{{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y') }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Estado</span>
                            <span>{{ ucfirst($pedido['estado']) }}</span>
                        </div>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span class="price">${{ number_format($pedido['total'], 2) }}</span>
                    </div>

                    <div style="margin-top: 18px;" class="d-flex flex-column gap-2">
                        @if($pedido['estado'] === 'pendiente')
                            <form action="/pedidos/{{ $pedido['id'] }}/cancelar" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-line w-100" onclick="return confirm('¿Cancelar este pedido?')">Cancelar pedido</button>
                            </form>
                        @endif
                        <a href="/pedidos" class="btn btn-ink w-100">Volver a mis pedidos</a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</section>

@endsection
