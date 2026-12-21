@extends('layouts.app')
@section('title', 'Mis pedidos — One Tap Laundry')
@section('content')

<section class="page-head">
    <div class="wrap">
        <span class="eyebrow">Historial</span>
        <h1>Mis pedidos</h1>
    </div>
</section>

<section class="section">
    <div class="wrap">
        @if(empty($pedidos))
            <div class="empty-state">
                <span class="eyebrow" style="justify-content: center;">Sin pedidos</span>
                <h2>No tienes pedidos aún</h2>
                <p>Cuando confirmes tu primer pedido aparecerá aquí con su estado y detalle.</p>
                <a href="/catalogo" class="btn btn-ink">Ver catálogo</a>
            </div>
        @else
            <div class="panel">
                <div class="table-responsive">
                    <table class="table-clean">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedidos as $pedido)
                                <tr>
                                    <td><strong>#{{ $pedido['id'] }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y H:i') }}</td>
                                    <td><strong>${{ number_format($pedido['total'], 2) }}</strong></td>
                                    <td>
                                        @if($pedido['estado'] === 'pendiente')
                                            <span class="badge-soft badge-pending">Pendiente</span>
                                        @elseif($pedido['estado'] === 'pagado')
                                            <span class="badge-soft badge-paid">Pagado</span>
                                        @else
                                            <span class="badge-soft badge-cancelled">Cancelado</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                                            <a href="/pedidos/{{ $pedido['id'] }}" class="btn btn-line btn-sm">Ver detalle</a>
                                            @if($pedido['estado'] === 'pendiente')
                                                <form action="/pedidos/{{ $pedido['id'] }}/cancelar" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-line btn-sm" onclick="return confirm('¿Cancelar este pedido?')">Cancelar</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
