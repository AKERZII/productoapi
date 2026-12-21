@extends('layouts.app')
@section('title', 'Contacto — One Tap Laundry')
@section('content')

<section class="page-head">
    <div class="wrap">
        <span class="eyebrow">Contacto</span>
        <h1>Hablemos de tu ropa</h1>
        <p>¿Tienes una prenda delicada, un pedido grande o una duda antes de ordenar? Escríbenos y te orientamos.</p>
    </div>
</section>

<section class="section">
    <div class="wrap two-col" style="align-items: start;">
        <div>
            <h2 style="font-size: 26px;">Datos de contacto</h2>
            <ul class="info-list" style="margin-top: 16px;">
                <li>
                    <strong>Correo</strong>
                    <span><a href="mailto:hola@onetap.example" style="color: var(--ink); font-weight: 600;">hola@onetap.example</a></span>
                </li>
                <li>
                    <strong>Zona</strong>
                    <span>Guadalajara, Jalisco. Recolección y entrega a domicilio.</span>
                </li>
                <li>
                    <strong>Horario</strong>
                    <span>Lunes a sábado, de 8:00 a 20:00.</span>
                </li>
                <li>
                    <strong>Pedidos</strong>
                    <span>Los pedidos se arman desde el <a href="/catalogo" style="color: var(--ink); font-weight: 600;">catálogo</a>, no por correo.</span>
                </li>
            </ul>

            <div class="panel" style="margin-top: 24px; background: var(--surface);">
                <div class="panel-body">
                    <span class="eyebrow">Nota</span>
                    <p style="margin-top: 10px; color: var(--muted); font-size: 14.5px;">Este sitio es una demostración de tienda en línea. El correo es de ejemplo y no recibe mensajes reales.</p>
                </div>
            </div>
        </div>

        <div>
            <h2 style="font-size: 26px;">Preguntas frecuentes</h2>
            <div style="margin-top: 16px;">
                <div class="faq-item">
                    <h3>¿Cada cuánto recogen y entregan?</h3>
                    <p>Al confirmar tu pedido acordamos la recolección. El servicio express intenta devolver la ropa el mismo día, siempre que haya disponibilidad.</p>
                </div>
                <div class="faq-item">
                    <h3>¿Puedo cancelar un pedido?</h3>
                    <p>Sí, mientras esté en estado pendiente. Al cancelarlo, la existencia de cada servicio se repone automáticamente.</p>
                </div>
                <div class="faq-item">
                    <h3>¿Cómo sé si un servicio está disponible?</h3>
                    <p>El catálogo muestra la disponibilidad en tiempo real y el carrito valida las cantidades contra el inventario antes de confirmar.</p>
                </div>
                <div class="faq-item">
                    <h3>¿Necesito cuenta para pedir?</h3>
                    <p>Puedes armar tu carrito sin iniciar sesión, pero para confirmar el pedido sí necesitas una cuenta.</p>
                </div>
            </div>
            <div style="margin-top: 24px;">
                <a href="/catalogo" class="btn btn-ink">Ir al catálogo</a>
            </div>
        </div>
    </div>
</section>

@endsection
