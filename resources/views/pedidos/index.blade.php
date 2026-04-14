@extends('layouts.app')
@section('title', 'Mis Pedidos — Tintorería Elegante')
@section('content')

<div class="container py-5">
    <h2 class="section-title mb-4">📦 Mis Pedidos</h2>

    @if(empty($pedidos))
        <div class="text-center py-5">
            <div class="fs-1">📦</div>
            <h4>No tienes pedidos aún</h4>
            <a href="/catalogo" class="btn btn-primary mt-3">Ver Catálogo</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th># Pedido</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidos as $pedido)
                    <tr>
                        <td>#{{ $pedido['id'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y H:i') }}</td>
                        <td>${{ number_format($pedido['total'], 2) }}</td>
                        <td>
                            @if($pedido['estado'] === 'pendiente')
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @elseif($pedido['estado'] === 'pagado')
                                <span class="badge bg-success">Pagado</span>
                            @else
                                <span class="badge bg-danger">Cancelado</span>
                            @endif
                        </td>
                        <td>
                            <a href="/pedidos/{{ $pedido['id'] }}" class="btn btn-sm btn-primary">Ver detalle</a>
                            @if($pedido['estado'] === 'pendiente')
                                <form action="/pedidos/{{ $pedido['id'] }}/cancelar" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Cancelar pedido?')">Cancelar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection