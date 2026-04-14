@extends('layouts.app')
@section('title', 'Inicio — Tintorería Elegante')
@section('content')

{{-- Hero --}}
<section class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Tu ropa merece <span>lo mejor</span></h1>
        <p class="lead mb-4">Servicio profesional de tintorería y lavandería en Guadalajara.<br>Más de 20 años cuidando tus prendas favoritas.</p>
        <a href="/catalogo" class="btn btn-dorado btn-lg me-2">Ver Servicios</a>
        <a href="/contacto" class="btn btn-outline-light btn-lg">Contáctanos</a>
    </div>
</section>

{{-- Por qué elegirnos --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">¿Por qué elegirnos?</h2>
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="card p-4 h-100">
                    <div class="fs-1 mb-3">🏆</div>
                    <h5>Calidad Premium</h5>
                    <p class="text-muted small">Usamos los mejores productos y técnicas para cuidar tus prendas.</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card p-4 h-100">
                    <div class="fs-1 mb-3">⚡</div>
                    <h5>Servicio Express</h5>
                    <p class="text-muted small">Entrega el mismo día para situaciones de emergencia.</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card p-4 h-100">
                    <div class="fs-1 mb-3">🌿</div>
                    <h5>Eco-Friendly</h5>
                    <p class="text-muted small">Productos biodegradables que cuidan el medio ambiente.</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card p-4 h-100">
                    <div class="fs-1 mb-3">🚚</div>
                    <h5>A Domicilio</h5>
                    <p class="text-muted small">Recogemos y entregamos tu ropa en la puerta de tu casa.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Servicios destacados --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title mb-4">Servicios Destacados</h2>
        @if(isset($productos) && count($productos) > 0)
        <div class="row g-4">
            @foreach(array_slice($productos, 0, 3) as $producto)
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="{{ $producto['imagen1'] }}" class="card-img-top" alt="{{ $producto['nombre'] }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $producto['nombre'] }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($producto['descripcion'], 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="precio">${{ number_format($producto['precio'], 2) }}</span>
                            <a href="/catalogo/{{ $producto['id'] }}" class="btn btn-primary btn-sm">Ver detalle</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        <div class="text-center mt-4">
            <a href="/catalogo" class="btn btn-dorado">Ver todos los servicios</a>
        </div>
    </div>
</section>

{{-- Testimonios --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Lo que dicen nuestros clientes</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <p class="text-muted">"Excelente servicio, mi traje quedó como nuevo. Lo recomiendo ampliamente."</p>
                    <strong>— Carlos M.</strong>
                    <small class="text-warning">★★★★★</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <p class="text-muted">"Entregaron mis cortinas limpias y a tiempo. El precio es muy accesible."</p>
                    <strong>— María G.</strong>
                    <small class="text-warning">★★★★★</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <p class="text-muted">"El servicio express me salvó para una boda. ¡Gracias Tintorería Elegante!"</p>
                    <strong>— Roberto S.</strong>
                    <small class="text-warning">★★★★★</small>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection