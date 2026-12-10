<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123c5a">
    <title>@yield('title', 'Institut JIKAZE | Kiwanja')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link
        href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >
    <link href="{{ asset('css/app-shell.css') }}" rel="stylesheet">
    <link href="{{ asset('css/public-site.css') }}" rel="stylesheet">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body class="public-layout">
<header class="public-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark public-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('accueil') }}#accueil">
                <span class="public-brand-mark" aria-hidden="true">IJ</span>
                <span>
                    <span class="d-block fw-bold lh-sm">INSTITUT JIKAZE</span>
                    <span class="d-block small opacity-75">Kiwanja · Buturande</span>
                </span>
            </a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navigationPublique"
                aria-controls="navigationPublique"
                aria-expanded="false"
                aria-label="Ouvrir la navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navigationPublique">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('accueil') }}#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('accueil') }}#presentation">Présentation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('accueil') }}#historique">Historique</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('accueil') }}#organisation">Organisation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('accueil') }}#options">Options</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-light btn-sm fw-semibold px-3" href="{{ route('connexion') }}">
                            Accéder à l’administration
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

@yield('content')

<footer class="public-footer py-4">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-lg-5">
                <div class="fw-bold">INSTITUT JIKAZE</div>
                <div class="small opacity-75">Kiwanja, quartier Buturande</div>
            </div>
            <div class="col-lg-4">
                <nav class="d-flex flex-wrap gap-3 small" aria-label="Liens de pied de page">
                    <a href="{{ route('accueil') }}#presentation">Présentation</a>
                    <a href="{{ route('accueil') }}#historique">Historique</a>
                    <a href="{{ route('accueil') }}#organisation">Organisation</a>
                    <a href="{{ route('connexion') }}">Connexion</a>
                </nav>
            </div>
            <div class="col-lg-3 text-lg-end small opacity-75">
                © {{ date('Y') }} Institut JIKAZE. Tous droits réservés.
            </div>
        </div>
    </div>
</footer>

<script
    src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
    crossorigin="anonymous"
></script>
</body>
</html>
