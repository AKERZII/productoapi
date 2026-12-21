@extends('layouts.app')
@section('title', 'Catálogo de servicios — One Tap Laundry')
@section('content')

<section class="page-head">
    <div class="wrap">
        <span class="eyebrow">Catálogo</span>
        <h1>Servicios de tintorería y lavandería</h1>
        <p>Precios en pesos mexicanos. La disponibilidad se actualiza con cada pedido.</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @elseif(isset($productos) && count($productos) > 0)
            <div class="svc-grid">
                @foreach($productos as $producto)
                    <a href="/catalogo/{{ $producto['id'] }}" class="svc-card">
                        <div class="svc-media">
                            <img src="{{ $producto['imagen1'] }}" alt="{{ $producto['nombre'] }}" loading="lazy">
                        </div>
                        <div class="svc-body">
                            <h3>{{ $producto['nombre'] }}</h3>
                            <p>{{ Str::limit($producto['descripcion'], 110) }}</p>
                            <div class="svc-foot">
                                <span class="price">${{ number_format($producto['precio'], 0) }} <small>MXN</small></span>
                                @if($producto['existencia'] > 0)
                                    <span class="avail"><i></i> Disponible</span>
                                @else
                                    <span class="avail is-out"><i></i> Sin disponibilidad</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h2>No hay servicios disponibles</h2>
                <p>Por ahora no tenemos servicios publicados. Vuelve a intentarlo más tarde.</p>
                <a href="/" class="btn btn-ink">Volver al inicio</a>
            </div>
        @endif
    </div>
</section>

@endsection
