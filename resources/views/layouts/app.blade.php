<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Libros') · Biblioteca</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand" href="{{ route('library.books.index') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                    </svg>
                </span>
                <span class="brand__text">
                    <span class="brand__name">Biblioteca</span>
                    <span class="brand__tagline">Gestión de libros</span>
                </span>
            </a>

            <nav class="main-nav" aria-label="Navegación principal">
                <a href="{{ route('library.books.index') }}"
                   class="main-nav__link {{ request()->routeIs('library.books.*') ? 'is-active' : '' }}">
                    Libros
                </a>
                <a href="{{ route('library.categories.index') }}"
                   class="main-nav__link {{ request()->routeIs('library.categories.*') ? 'is-active' : '' }}">
                    Categorías
                </a>
                <a href="{{ url('/books') }}" target="_blank" rel="noopener" class="main-nav__link main-nav__link--api">
                    API JSON
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"/>
                        <path d="M7 7h10v10"/>
                    </svg>
                </a>
            </nav>
        </div>
    </header>

    <main class="container main">
        @if (session('success'))
            <div class="alert alert--success" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert--error" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <span>Biblioteca · Prueba técnica con Laravel</span>
            <a href="{{ url('/books') }}" target="_blank" rel="noopener">Explorar API JSON</a>
        </div>
    </footer>

    <script>
        document.addEventListener('submit', function (event) {
            var message = event.target.getAttribute('data-confirm');

            if (message && ! window.confirm(message)) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
