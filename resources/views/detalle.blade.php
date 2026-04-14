@extends('layouts.app')
@section('title', isset($producto) ? $producto['nombre'].' — Tintorería Elegante' : 'Detalle')
@section('content')

<div class="container py-5">
    @if(isset($error))
        <div class="alert alert-danger">{{ $error }}</div>
    @elseif(isset($producto))
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Inicio</a></li>
                <li class="breadcrumb-item"><a href="/catalogo">Catálogo</a></li>
                <li class="breadcrumb-item active">{{ $producto['nombre'] }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            {{-- Imágenes --}}
            <div class="col-md-6">
                <div id="carouselProducto" class="carousel slide shadow rounded" data-bs-ride="carousel">
                    <div class="carousel-inner rounded">
                        @foreach(['imagen1','imagen2','imagen3'] as $i => $img)
                            @if(!empty($producto[$img]))
                            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                <img src="{{ $producto[$img] }}" class="d-block w-100" style="height:380px;object-fit:cover;" alt="Imagen {{ $i+1 }}">
                            </div>
                            @endif
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>

                {{-- Miniaturas --}}
                <div class="d-flex gap-2 mt-3">
                    @foreach(['imagen1','imagen2','imagen3'] as $img)
                        @if(!empty($producto[$img]))
                        <img src="{{ $producto[$img] }}" class="rounded" style="width:80px;height:60px;object-fit:cover;cursor:pointer;border:2px solid #ddd;" alt="miniatura">
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Info --}}
            <div class="col-md-6">
                <h1 class="fw-bold mb-2">{{ $producto['nombre'] }}</h1>
                <div class="precio mb-3">${{ number_format($producto['precio'], 2) }} <small class="text-muted fs-6">MXN</small></div>

                <div class="mb-3">
                    @if($producto['existencia'] > 0)
                        <span class="badge bg-success fs-6">✅ Disponible</span>
                        <small class="text-muted ms-2">{{ $producto['existencia'] }} lugares disponibles</small>
                    @else
                        <span class="badge bg-danger fs-6">❌ Sin disponibilidad</span>
                    @endif
                </div>

                <hr>
                <h5>Descripción del servicio</h5>
                <p class="text-muted">{{ $producto['descripcion'] }}</p>
                <hr>

                {{-- Botón agregar al carrito --}}
                @if($producto['existencia'] > 0)
                <form action="/carrito/agregar" method="POST" class="mt-3">
                    @csrf
                    <input type="hidden" name="id" value="{{ $producto['id'] }}">
                    <input type="hidden" name="nombre" value="{{ $producto['nombre'] }}">
                    <input type="hidden" name="precio" value="{{ $producto['precio'] }}">
                    <input type="hidden" name="imagen" value="{{ $producto['imagen1'] }}">
                    <div class="d-flex gap-2 align-items-center mb-3">
                        <label class="fw-bold">Cantidad:</label>
                        <input type="number" name="cantidad" value="1" min="1" max="{{ $producto['existencia'] }}" class="form-control" style="width:80px;">
                    </div>
                    <button type="submit" class="btn btn-dorado btn-lg w-100">
                        🛒 Agregar al carrito
                    </button>
                </form>
                @endif

                <a href="/catalogo" class="btn btn-outline-secondary w-100 mt-2">← Volver al catálogo</a>
            </div>
        </div>
    @endif
</div>

@endsection