@extends('layouts.app')
@section('title', 'Catálogo — Tintorería Elegante')
@section('content')

<section class="hero text-center py-4">
    <div class="container">
        <h1 class="fw-bold">Catálogo de <span style="color:var(--dorado)">Servicios</span></h1>
        <p class="lead">Todos nuestros servicios profesionales de tintorería</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @elseif(isset($productos) && count($productos) > 0)
            <div class="row g-4">
                @foreach($productos as $producto)
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100">
                        <img src="{{ $producto['imagen1'] }}" class="card-img-top" alt="{{ $producto['nombre'] }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $producto['nombre'] }}</h5>
                            <p class="card-text text-muted small flex-grow-1">{{ Str::limit($producto['descripcion'], 100) }}</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="precio">${{ number_format($producto['precio'], 2) }}</span>
                                    @if($producto['existencia'] > 0)
                                        <span class="badge bg-success badge-existencia">Disponible</span>
                                    @else
                                        <span class="badge bg-danger badge-existencia">Sin disponibilidad</span>
                                    @endif
                                </div>
                                <a href="/catalogo/{{ $producto['id'] }}" class="btn btn-primary w-100">Ver detalle</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <div class="fs-1">🧺</div>
                <h4>No hay servicios disponibles</h4>
                <p class="text-muted">Por favor intente más tarde</p>
            </div>
        @endif
    </div>
</section>

@endsection