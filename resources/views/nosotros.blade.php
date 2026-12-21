@extends('layouts.app')
@section('title', 'Nosotros — Tintorería Elegante')
@section('content')

<section class="hero text-center py-4">
    <div class="container">
        <h1 class="fw-bold">Sobre <span style="color:var(--dorado)">Nosotros</span></h1>
        <p class="lead">Conoce nuestra historia y valores</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="section-title mb-3">Nuestra Historia</h2>
                <p>Tintorería Elegante nació en 2004 en el corazón de Guadalajara con un sueño simple: brindar el mejor servicio de limpieza de ropa en la región. Desde nuestros inicios, nos comprometimos con la calidad, la honestidad y el cuidado de cada prenda que llega a nuestras manos.</p>
                <p>Hoy, más de 20 años después, contamos con un equipo de 15 profesionales altamente capacitados y la tecnología más avanzada en limpieza textil, sirviendo a miles de familias tapatías cada año.</p>
                <p>Nuestro compromiso con el medio ambiente nos llevó a adoptar procesos eco-friendly y productos biodegradables desde 2015, siendo pioneros en el sector en Jalisco.</p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('images/nosotros/tintoreria.jpg') }}" class="img-fluid rounded shadow" alt="Nuestra tintorería">
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title mb-4">Misión, Visión y Valores</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100 border-0 shadow-sm">
                    <div class="fs-2 mb-2">🎯</div>
                    <h5>Misión</h5>
                    <p class="text-muted">Brindar servicios de limpieza textil de alta calidad que superen las expectativas de nuestros clientes, cuidando cada prenda como si fuera nuestra.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 border-0 shadow-sm">
                    <div class="fs-2 mb-2">🔭</div>
                    <h5>Visión</h5>
                    <p class="text-muted">Ser la tintorería líder en el occidente de México, reconocida por su innovación, calidad y compromiso con la sustentabilidad ambiental.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 border-0 shadow-sm">
                    <div class="fs-2 mb-2">💎</div>
                    <h5>Valores</h5>
                    <ul class="text-muted list-unstyled">
                        <li>✅ Honestidad</li>
                        <li>✅ Calidad</li>
                        <li>✅ Responsabilidad</li>
                        <li>✅ Innovación</li>
                        <li>✅ Sustentabilidad</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Nuestro Equipo</h2>
        <div class="row g-4 justify-content-center">
            @foreach([['nombre'=>'Ana López','cargo'=>'Directora General','seed'=>'ana'],['nombre'=>'Carlos Ruiz','cargo'=>'Jefe de Operaciones','seed'=>'carlos'],['nombre'=>'María Torres','cargo'=>'Atención al Cliente','seed'=>'maria']] as $miembro)
            <div class="col-md-3">
                <div class="card p-3">
                    <img src="{{ asset('images/nosotros/equipo-'.$miembro['seed'].'.jpg') }}" class="rounded-circle mx-auto d-block mb-3" width="100" height="100" style="object-fit:cover" alt="{{ $miembro['nombre'] }}">
                    <h6>{{ $miembro['nombre'] }}</h6>
                    <small class="text-muted">{{ $miembro['cargo'] }}</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection