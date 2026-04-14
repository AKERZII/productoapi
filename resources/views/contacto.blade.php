@extends('layouts.app')
@section('title', 'Contacto — Tintorería Elegante')
@section('content')

<section class="hero text-center py-4">
    <div class="container">
        <h1 class="fw-bold">Contáct<span style="color:var(--dorado)">anos</span></h1>
        <p class="lead">Estamos para servirte</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6">
                <h2 class="section-title mb-4">Envíanos un mensaje</h2>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" placeholder="Tu nombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" placeholder="tu@correo.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" placeholder="(33) 0000-0000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Servicio de interés</label>
                        <select class="form-select">
                            <option>Selecciona un servicio...</option>
                            <option>Lavado de ropa</option>
                            <option>Limpieza en seco</option>
                            <option>Planchado</option>
                            <option>Servicio Express</option>
                            <option>Otro</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mensaje</label>
                        <textarea class="form-control" rows="4" placeholder="¿En qué podemos ayudarte?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Enviar mensaje</button>
                </form>
            </div>
            <div class="col-md-6">
                <h2 class="section-title mb-4">Información de contacto</h2>
                <ul class="list-unstyled">
                    <li class="mb-3"><strong>📍 Dirección:</strong><br>Av. Vallarta 1234, Col. Americana<br>Guadalajara, Jalisco, C.P. 44160</li>
                    <li class="mb-3"><strong>📞 Teléfono:</strong><br>(33) 1234-5678</li>
                    <li class="mb-3"><strong>✉️ Email:</strong><br>contacto@tintoreriaelegante.mx</li>
                    <li class="mb-3"><strong>🕐 Horario:</strong><br>Lunes a Viernes: 8:00am - 8:00pm<br>Sábado: 9:00am - 6:00pm<br>Domingo: Cerrado</li>
                </ul>
                <div class="card p-3 bg-light mt-4">
                    <h6>📱 Síguenos en redes sociales</h6>
                    <div class="d-flex gap-3 mt-2">
                        <a href="#" class="btn btn-outline-primary btn-sm">Facebook</a>
                        <a href="#" class="btn btn-outline-danger btn-sm">Instagram</a>
                        <a href="#" class="btn btn-outline-info btn-sm">Twitter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection