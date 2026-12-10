<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123c5a">
    <title>@yield('title', 'Institut JIKAZE')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link
        href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >
    @stack('page-styles')
    <link href="{{ asset('css/app-shell.css') }}" rel="stylesheet">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body class="guest-layout">
<header class="app-topbar navbar navbar-dark">
    <div class="container-fluid">
        <a class="app-brand navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <span class="app-brand-mark" aria-hidden="true">IJ</span>
            <span>
                <span class="d-block fw-bold lh-sm">INSTITUT JIKAZE</span>
                <span class="d-block small opacity-75">Gestion scolaire</span>
            </span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <button
                class="btn btn-sm btn-outline-light"
                type="button"
                data-theme-toggle
                aria-label="Activer le thème sombre"
                aria-pressed="false"
            >
                Thème sombre
            </button>
            <a class="btn btn-sm btn-outline-light" href="{{ route('cahiers_cotes.index') }}">Cahier de côtes</a>
            <a class="btn btn-sm btn-outline-light" href="{{ route('dashboard') }}">Accueil</a>
        </div>
    </div>
</header>

<main class="guest-content container py-5">
    @yield('content')
</main>

<footer class="guest-footer">
    Institut JIKAZE · Kiwanja, Nord-Kivu
</footer>
</body>
</html>
