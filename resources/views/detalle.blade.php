@extends('layouts.app')
@section('title', isset($producto) ? $producto['nombre'].' — One Tap Laundry' : 'Detalle del servicio')
@section('content')

<div class="wrap">
    <nav class="crumbs" aria-label="Ruta">
        <a href="/">Inicio</a>
        <span class="sep">/</span>
        <a href="/catalogo">Catálogo</a>
        <span class="sep">/</span>
        <span>{{ isset($producto) ? $producto['nombre'] : 'Detalle' }}</span>
    </nav>
</div>

<section class="section" style="padding-top: 34px;">
    <div class="wrap">
        @if(isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @elseif(isset($producto))
            @php
                $imagenes = collect(['imagen1', 'imagen2', 'imagen3'])
                    ->map(fn ($img) => $producto[$img] ?? null)
                    ->filter()
                    ->values();
            @endphp

            <div class="detail-grid">
                <div>
                    <div class="gallery-main">
                        <img id="galleryMain" src="{{ $imagenes->first() }}" alt="{{ $producto['nombre'] }}">
                    </div>

                    @if($imagenes->count() > 1)
                        <div class="gallery-thumbs">
                            @foreach($imagenes as $i => $img)
                                <button type="button" class="thumb {{ $i === 0 ? 'is-active' : '' }}" data-src="{{ $img }}" aria-label="Ver imagen {{ $i + 1 }}">
                                    <img src="{{ $img }}" alt="Imagen {{ $i + 1 }} de {{ $producto['nombre'] }}" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="detail-info">
                    @if($producto['existencia'] > 0)
                        <span class="avail"><i></i> Disponible · {{ $producto['existencia'] }} lugares</span>
                    @else
                        <span class="avail is-out"><i></i> Sin disponibilidad por ahora</span>
                    @endif

                    <h1 style="margin-top: 14px;">{{ $producto['nombre'] }}</h1>
                    <div class="detail-price">${{ number_format($producto['precio'], 2) }} <small>MXN</small></div>

                    <hr class="rule">

                    <h2 style="font-size: 18px; letter-spacing: 0;">Qué incluye</h2>
                    <p class="detail-desc">{{ $producto['descripcion'] }}</p>

                    <hr class="rule">

                    @if($producto['existencia'] > 0)
                        <form action="/carrito/agregar" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $producto['id'] }}">
                            <input type="hidden" name="nombre" value="{{ $producto['nombre'] }}">
                            <input type="hidden" name="precio" value="{{ $producto['precio'] }}">
                            <input type="hidden" name="imagen" value="{{ $producto['imagen1'] }}">

                            <div class="qty-row">
                                <div class="qty-field">
                                    <label class="label" for="cantidad">Cantidad</label>
                                    <input id="cantidad" type="number" name="cantidad" value="1" min="1" max="{{ $producto['existencia'] }}" class="input">
                                </div>
                                <button type="submit" class="btn btn-gold btn-lg" style="flex: 1; min-width: 200px;">
                                    Agregar al carrito
                                </button>
                            </div>
                        </form>
                    @else
                        <p class="field-hint" style="margin-bottom: 12px;">Este servicio no tiene lugares disponibles en este momento.</p>
                    @endif

                    <div style="margin-top: 16px;">
                        <a href="/catalogo" class="btn btn-line w-100">Volver al catálogo</a>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($producto) && isset($relacionados) && $relacionados->count() > 0)
            <div class="related-block">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Sigue explorando</span>
                        <h2>Otros servicios</h2>
                    </div>
                    <a href="/catalogo" class="btn btn-line btn-sm">Ver todo el catálogo</a>
                </div>
                <div class="svc-grid">
                    @foreach($relacionados as $rel)
                        <a href="/catalogo/{{ $rel['id'] }}" class="svc-card">
                            <div class="svc-media">
                                <img src="{{ $rel['imagen1'] }}" alt="{{ $rel['nombre'] }}" loading="lazy">
                            </div>
                            <div class="svc-body">
                                <h3>{{ $rel['nombre'] }}</h3>
                                <p>{{ $rel['descripcion'] }}</p>
                                <div class="svc-foot">
                                    <span class="price">${{ number_format($rel['precio'], 0) }} <small>MXN</small></span>
                                    @if($rel['existencia'] > 0)
                                        <span class="avail"><i></i> Disponible</span>
                                    @else
                                        <span class="avail is-out"><i></i> Sin disponibilidad</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<script>
    document.querySelectorAll('.thumb').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const main = document.getElementById('galleryMain');
            if (main) main.src = thumb.dataset.src;
            document.querySelectorAll('.thumb').forEach((t) => t.classList.remove('is-active'));
            thumb.classList.add('is-active');
        });
    });
</script>

@endsection
