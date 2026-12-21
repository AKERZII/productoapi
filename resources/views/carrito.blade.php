@extends('layouts.app')
@section('title', 'Carrito — One Tap Laundry')
@section('content')

<section class="page-head">
    <div class="wrap">
        <span class="eyebrow">Tu pedido</span>
        <h1>Carrito</h1>
    </div>
</section>

<section class="section">
    <div class="wrap">
        @if(empty($carrito))
            <div class="empty-state">
                <span class="eyebrow" style="justify-content: center;">Carrito vacío</span>
                <h2>Todavía no agregas servicios</h2>
                <p>Entra al catálogo, elige lo que necesitas y vuelve aquí para confirmar tu pedido.</p>
                <a href="/catalogo" class="btn btn-ink">Ver catálogo</a>
            </div>
        @else
            <div class="cart-layout">
                <div>
                    <div class="panel">
                        <div class="table-responsive">
                            <table class="table-clean">
                                <thead>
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
                                                <div class="item-cell">
                                                    <img src="{{ $item['imagen'] }}" alt="" class="item-thumb">
                                                    <span class="item-name">{{ $item['nombre'] }}</span>
                                                </div>
                                            </td>
                                            <td>${{ number_format($item['precio'], 2) }}</td>
                                            <td>
                                                <form action="/carrito/actualizar" method="POST" class="d-flex gap-2 align-items-center">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="input input-sm" style="width: 68px;" aria-label="Cantidad de {{ $item['nombre'] }}">
                                                    <button type="submit" class="btn btn-line btn-sm">Actualizar</button>
                                                </form>
                                            </td>
                                            <td><strong>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</strong></td>
                                            <td style="text-align: right;">
                                                <form action="/carrito/eliminar" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $item['id'] }}">
                                                    <button type="submit" class="btn btn-line btn-sm" aria-label="Quitar {{ $item['nombre'] }}">Quitar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <form action="/carrito/vaciar" method="POST" style="margin-top: 14px;">
                        @csrf
                        <button type="submit" class="btn btn-line btn-sm">Vaciar carrito</button>
                    </form>
                </div>

                <aside class="summary-card">
                    <h2 style="font-size: 22px;">Resumen</h2>
                    @php $total = array_sum(array_map(fn ($i) => $i['precio'] * $i['cantidad'], $carrito)); @endphp
                    <div style="margin-top: 14px;">
                        <div class="summary-row">
                            <span>Servicios ({{ count($carrito) }})</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Recolección y entrega</span>
                            <span>Incluido</span>
                        </div>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span class="price">${{ number_format($total, 2) }}</span>
                    </div>

                    <div style="margin-top: 18px;">
                        @if(session('usuario'))
                            <form action="/pedidos/crear" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-gold btn-lg w-100">Confirmar pedido</button>
                            </form>
                        @else
                            <a href="/login" class="btn btn-ink btn-lg w-100">Inicia sesión para pedir</a>
                            <p class="field-hint" style="margin-top: 10px; text-align: center;">¿No tienes cuenta? <a href="/registro" style="color: var(--ink); font-weight: 600;">Regístrate</a></p>
                        @endif
                    </div>
                </aside>
            </div>
        @endif
    </div>
</section>

@endsection
