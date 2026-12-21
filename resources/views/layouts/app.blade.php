<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'One Tap Laundry — Tintorería y lavandería a domicilio')</title>
    <meta name="description" content="@yield('description', 'Lavado por kilo, limpieza en seco, planchado y servicio express. Pide en línea y recibe tu ropa limpia en casa.')">
    @vite(['resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=IBM+Plex+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
@php
    $carrito = session('carrito', []);
    $totalItems = array_sum(array_column($carrito, 'cantidad'));
@endphp

<header class="site-header">
    <div class="wrap">
        <div class="nav-row">
            <a href="/" class="brand" aria-label="One Tap Laundry, inicio">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3c3.5 4.1 6 7.2 6 10.2A6 6 0 0 1 6 13.2C6 10.2 8.5 7.1 12 3z"/>
                        <path d="M9.5 14.2c.4 1.3 1.4 2 2.7 2.1"/>
                    </svg>
                </span>
                One Tap <em>Laundry</em>
            </a>

            <nav class="nav-links" aria-label="Principal">
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Inicio</a>
                <a class="nav-link {{ request()->is('nosotros') ? 'active' : '' }}" href="/nosotros">Nosotros</a>
                <a class="nav-link {{ request()->is('catalogo*') ? 'active' : '' }}" href="/catalogo">Catálogo</a>
                <a class="nav-link {{ request()->is('contacto') ? 'active' : '' }}" href="/contacto">Contacto</a>
            </nav>

            <div class="nav-right">
                <a href="/carrito" class="cart-link" aria-label="Ver carrito ({{ $totalItems }} servicios)">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 7h12l1.2 12.2a1 1 0 0 1-1 1.1H5.8a1 1 0 0 1-1-1.1L6 7z"/>
                        <path d="M9 7V5.8A3 3 0 0 1 12 3a3 3 0 0 1 3 2.8V7"/>
                    </svg>
                    @if($totalItems > 0)
                        <span class="cart-badge">{{ $totalItems }}</span>
                    @endif
                </a>

                @if(session('usuario'))
                    <div class="user-menu" id="userMenu">
                        <button type="button" class="user-btn" id="userToggle" aria-expanded="false" aria-controls="userDropdown">
                            {{ session('usuario')['nombre'] }}
                            <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2 4l4 4 4-4"/></svg>
                        </button>
                        <div class="user-dropdown" id="userDropdown">
                            <a href="/perfil">Mi perfil</a>
                            <a href="/pedidos">Mis pedidos</a>
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit">Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="/login" class="btn btn-ink btn-sm d-none-mobile">Iniciar sesión</a>
                @endif

                <button type="button" class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobileNav">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <nav class="mobile-nav" id="mobileNav" aria-label="Menú móvil">
            <a href="/">Inicio</a>
            <a href="/nosotros">Nosotros</a>
            <a href="/catalogo">Catálogo</a>
            <a href="/contacto">Contacto</a>
            @if(session('usuario'))
                <a href="/perfil">Mi perfil</a>
                <a href="/pedidos">Mis pedidos</a>
            @else
                <a href="/login">Iniciar sesión</a>
                <a href="/registro">Crear cuenta</a>
            @endif
        </nav>
    </div>
</header>

<main>
    @if(session('success'))
        <div class="flash-wrap">
            <div class="alert alert-success d-flex justify-content-between align-items-center gap-3" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" aria-label="Cerrar" onclick="this.parentElement.remove()"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="flash-wrap">
            <div class="alert alert-danger d-flex justify-content-between align-items-center gap-3" role="alert">
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close" aria-label="Cerrar" onclick="this.parentElement.remove()"></button>
            </div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <a href="/" class="brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3c3.5 4.1 6 7.2 6 10.2A6 6 0 0 1 6 13.2C6 10.2 8.5 7.1 12 3z"/>
                            <path d="M9.5 14.2c.4 1.3 1.4 2 2.7 2.1"/>
                        </svg>
                    </span>
                    One Tap <em>Laundry</em>
                </a>
                <p>Lavado por kilo, limpieza en seco, planchado y servicio express. Recogemos y entregamos tu ropa en Guadalajara.</p>
            </div>
            <div>
                <div class="footer-title">Navegación</div>
                <ul class="footer-links">
                    <li><a href="/">Inicio</a></li>
                    <li><a href="/nosotros">Nosotros</a></li>
                    <li><a href="/catalogo">Catálogo</a></li>
                    <li><a href="/contacto">Contacto</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-title">Contacto</div>
                <ul class="footer-links">
                    <li><a href="mailto:hola@onetap.example">hola@onetap.example</a></li>
                    <li>Guadalajara, Jalisco</li>
                    <li>Lunes a sábado, 8:00 a 20:00</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} One Tap Laundry. Proyecto de demostración.</span>
            <span>Hecho con Laravel</span>
        </div>
    </div>
</footer>

<script>
    const navToggle = document.getElementById('navToggle');
    const mobileNav = document.getElementById('mobileNav');
    if (navToggle && mobileNav) {
        navToggle.addEventListener('click', () => {
            const open = mobileNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    const userMenu = document.getElementById('userMenu');
    const userToggle = document.getElementById('userToggle');
    if (userMenu && userToggle) {
        userToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = userMenu.classList.toggle('is-open');
            userToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', () => {
            userMenu.classList.remove('is-open');
            userToggle.setAttribute('aria-expanded', 'false');
        });
    }
</script>
</body>
</html>
