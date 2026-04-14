<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'One Tap Laundry')</title>
    @vite(['resources/js/app.js'])
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="/">
            🧺 One Tap <span>Laundry</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('nosotros') ? 'active' : '' }}" href="/nosotros">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('catalogo*') ? 'active' : '' }}" href="/catalogo">Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contacto') ? 'active' : '' }}" href="/contacto">Contacto</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                {{-- Carrito --}}
                <a href="/carrito" class="text-white cart-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                    </svg>
                    @php $carrito = session('carrito', []); $totalItems = array_sum(array_column($carrito, 'cantidad')); @endphp
                    @if($totalItems > 0)
                        <span class="cart-badge">{{ $totalItems }}</span>
                    @endif
                </a>
                {{-- Auth --}}
                @if(session('usuario'))
                    <div class="dropdown">
                        <a class="text-white dropdown-toggle text-decoration-none" href="#" data-bs-toggle="dropdown">
                            👤 {{ session('usuario')['nombre'] }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/perfil">Mi Perfil</a></li>
                            <li><a class="dropdown-item" href="/pedidos">Mis Pedidos</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">Cerrar Sesión</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="/login" class="btn btn-dorado btn-sm">Iniciar Sesión</a>
                @endif
            </div>
        </div>
    </div>
</nav>

{{-- CONTENIDO --}}
<main>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="text-white">🧺 One Tap Laundry</h5>
                <p class="small">Tu ropa, nuestra pasión. Más de 20 años brindando el mejor servicio de limpieza en Guadalajara.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-white">Navegación</h6>
                <ul class="list-unstyled small">
                    <li><a href="/">Inicio</a></li>
                    <li><a href="/nosotros">Nosotros</a></li>
                    <li><a href="/catalogo">Catálogo de Servicios</a></li>
                    <li><a href="/contacto">Contacto</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="text-white">Contacto</h6>
                <ul class="list-unstyled small">
                    <li>📍 Av. Vallarta 1234, Guadalajara, Jal.</li>
                    <li>📞 (33) 1234-5678</li>
                    <li>✉️ contacto@tintoreriaelegante.mx</li>
                    <li>🕐 Lun-Sáb: 8:00am - 8:00pm</li>
                </ul>
            </div>
        </div>
        <hr style="border-color: #444;">
        <p class="text-center small mb-0">© {{ date('Y') }} One Tap Laundry. Todos los derechos reservados.</p>
    </div>
</footer>

</body>
</html>