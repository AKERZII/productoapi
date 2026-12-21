@extends('layouts.app')
@section('title', 'Nosotros — One Tap Laundry')
@section('content')

<section class="page-head">
    <div class="wrap">
        <span class="eyebrow">Nosotros</span>
        <h1>Una tintorería que se pide en línea</h1>
        <p>One Tap Laundry junta el catálogo de servicios de una tintorería tradicional con un flujo de pedido sencillo: eliges, confirmas y nosotros pasamos por tu ropa.</p>
    </div>
</section>

<section class="section">
    <div class="wrap two-col">
        <div class="prose">
            <h2>Qué hacemos</h2>
            <p>Trabajamos con lavado por kilo, limpieza en seco, planchado profesional, servicio express y cuidado especializado para edredones, tenis, trajes, vestidos, tapicería y cortinas.</p>
            <p>Cada servicio tiene su precio publicado en el catálogo y una existencia que se descuenta al confirmar un pedido. Así sabes qué puedes pedir antes de pagar.</p>
            <p>Usamos detergentes biodegradables y separamos las prendas delicadas del lavado general. Si algo no se puede lavar como de costumbre, te lo decimos antes de cobrarte.</p>
            <div style="margin-top: 22px;">
                <a href="/catalogo" class="btn btn-ink">Ver el catálogo</a>
            </div>
        </div>
        <figure class="figure-frame" style="margin: 0;">
            <img src="{{ asset('images/nosotros/tintoreria.jpg') }}" alt="Ilustración de la fachada de One Tap Laundry" width="1200" height="800">
        </figure>
    </div>
</section>

<section class="values">
    <div class="wrap values-grid">
        <div class="value">
            <h3>Lavado por kilo</h3>
            <p>Para la ropa de diario: se pesa, se lava con detergente biodegradable y se entrega doblada.</p>
        </div>
        <div class="value">
            <h3>Limpieza especializada</h3>
            <p>Trajes, vestidos, edredones, tapicería y cortinas con tratamiento según el tipo de tela.</p>
        </div>
        <div class="value">
            <h3>Express</h3>
            <p>Recolección, limpieza y entrega el mismo día cuando la carga de trabajo lo permite.</p>
        </div>
        <div class="value">
            <h3>Pedidos claros</h3>
            <p>Puedes cancelar un pedido pendiente desde tu cuenta y el inventario se repone solo.</p>
        </div>
    </div>
</section>

<section class="band-dark">
    <div class="wrap band-row">
        <div>
            <span class="eyebrow">API incluida</span>
            <h2>También disponible como API REST</h2>
            <p>El mismo proyecto expone catálogo, registro, login con token y pedidos por usuario en rutas <code>/api</code>. La documentación está en el README del repositorio.</p>
        </div>
        <a href="/catalogo" class="btn btn-gold btn-lg">Empezar un pedido</a>
    </div>
</section>

@endsection
