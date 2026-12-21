@extends('layouts.app')
@section('title', 'One Tap Laundry — Tintorería y lavandería a domicilio')
@section('content')

<section class="hero-home">
    <div class="wrap hero-grid">
        <div>
            <span class="eyebrow">Tintorería y lavandería · Guadalajara</span>
            <h1>Ropa limpia <em>sin salir</em> de casa.</h1>
            <p class="hero-lede">
                Lavado por kilo, limpieza en seco, planchado y servicio express.
                Arma tu pedido en línea y nosotros recogemos y entregamos tu ropa.
            </p>
            <div class="hero-actions">
                <a href="/catalogo" class="btn btn-ink btn-lg">
                    Ver catálogo
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <a href="#como-funciona" class="btn btn-line btn-lg">Cómo funciona</a>
            </div>
            <div class="hero-meta">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12l5 5L20 7"/></svg>
                    Pedido en línea
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12l5 5L20 7"/></svg>
                    Precios claros desde el catálogo
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12l5 5L20 7"/></svg>
                    Recolección y entrega
                </span>
            </div>
        </div>

        <div class="hero-art">
            <figure class="hero-frame" style="margin: 0;">
                <img src="/images/servicios/lavado-1.jpg" alt="Ilustración de lavadora para el servicio de lavado por kilo" width="1000" height="633">
            </figure>
            <div class="hero-ticket">
                <strong>$45</strong>
                <span>Lavado por kilo<br>desde el catálogo</span>
            </div>
        </div>
    </div>
</section>

<section class="values">
    <div class="wrap values-grid">
        <div class="value">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.6 5.6L20.5 9l-4.2 4.2 1 5.8L12 16.3 6.7 19l1-5.8L3.5 9l5.9-.4L12 3z"/></svg>
                Por kilo o por pieza
            </h3>
            <p>Lavado al peso para la ropa de diario y limpieza especializada para prendas finas.</p>
        </div>
        <div class="value">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3L5 14h6l-1 7 8-11h-6l1-7z"/></svg>
                Servicio express
            </h3>
            <p>Recolección, limpieza y entrega el mismo día, sujeto a disponibilidad.</p>
        </div>
        <div class="value">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21c5-3 7-6.5 7-11V5l-7-2-7 2v5c0 4.5 2 8 7 11z"/><path d="M9 11.5l2 2 4-4.2"/></svg>
                Productos biodegradables
            </h3>
            <p>Detergentes que cuidan las telas y también el agua que se va por el drenaje.</p>
        </div>
        <div class="value">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/></svg>
                Recolección y entrega
            </h3>
            <p>Pasamos por tu ropa y te la devolvemos doblada o en gancho, lista para guardar.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-head">
            <div>
                <span class="eyebrow">Servicios destacados</span>
                <h2>Lo que más nos piden</h2>
            </div>
            <p>Elige un servicio para ver qué incluye, cuánto cuesta y cuántos lugares hay disponibles.</p>
        </div>

        @if($productos->count() > 0)
            <div class="svc-grid">
                @foreach($productos->take(3) as $producto)
                    <a href="/catalogo/{{ $producto['id'] }}" class="svc-card">
                        <div class="svc-media">
                            <img src="{{ $producto['imagen1'] }}" alt="{{ $producto['nombre'] }}" loading="lazy">
                        </div>
                        <div class="svc-body">
                            <h3>{{ $producto['nombre'] }}</h3>
                            <p>{{ Str::limit($producto['descripcion'], 96) }}</p>
                            <div class="svc-foot">
                                <span class="price">${{ number_format($producto['precio'], 0) }} <small>MXN</small></span>
                                <span class="link-arrow">
                                    Ver detalle
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        <div style="margin-top: 26px;">
            <a href="/catalogo" class="btn btn-line">Ver los {{ $productos->count() }} servicios</a>
        </div>
    </div>
</section>

<section class="section" id="como-funciona" style="padding-top: 0;">
    <div class="wrap">
        <div class="section-head">
            <div>
                <span class="eyebrow">Cómo funciona</span>
                <h2>Tres pasos y listo</h2>
            </div>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <span class="step-n">01</span>
                <h3>Elige tus servicios</h3>
                <p>Agrega al carrito lo que necesitas: lavado por kilo, planchado, una prenda especial o express.</p>
            </div>
            <div class="step-card">
                <span class="step-n">02</span>
                <h3>Confirma tu pedido</h3>
                <p>Inicia sesión o crea tu cuenta, revisa el total y confirma. El stock se descuenta al momento.</p>
            </div>
            <div class="step-card">
                <span class="step-n">03</span>
                <h3>Recogemos y entregamos</h3>
                <p>Pasamos por tu ropa y te la devolvemos limpia. Puedes seguir el estado desde “Mis pedidos”.</p>
            </div>
        </div>
    </div>
</section>

<section class="band-dark">
    <div class="wrap band-row">
        <div>
            <span class="eyebrow">Tu turno</span>
            <h2>¿Empezamos con tu ropa?</h2>
            <p>El catálogo tiene precios y existencias en tiempo real. Si tienes dudas, escríbenos y te respondemos.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="/catalogo" class="btn btn-gold btn-lg">Ver catálogo</a>
            <a href="/contacto" class="btn btn-line-light btn-lg">Contacto</a>
        </div>
    </div>
</section>

@endsection
