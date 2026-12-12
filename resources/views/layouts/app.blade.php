<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123c5a">
    <title>@yield('title', 'Gestion scolaire | Institut JIKAZE')</title>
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
    @stack('head-scripts')
</head>
<body>
<div class="app-shell">
    <header class="app-topbar navbar navbar-dark">
        <div class="container-fluid gap-3">
            <button
                class="btn btn-outline-light d-lg-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#appSidebar"
                aria-controls="appSidebar"
                aria-label="Ouvrir la navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <a
                class="app-brand navbar-brand d-flex align-items-center gap-2 me-auto"
                href="{{ match (auth()->user()?->role) {
                    \App\UserRole::Student => route('eleve.dashboard'),
                    \App\UserRole::Accountant => route('finance.dashboard'),
                    \App\UserRole::Teacher => route('teacher.dashboard'),
                    \App\UserRole::Secretary => route('secretary.dashboard'),
                    \App\UserRole::Prefect => route('prefect.dashboard'),
                    default => route('dashboard'),
                } }}"
            >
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
                    <span class="topbar-action-label">Thème sombre</span>
                </button>
                @auth
                    @if (! auth()->user()->hasRole(\App\UserRole::Student))
                        <a
                            class="btn btn-sm btn-outline-light position-relative"
                            href="{{ route('notifications.index') }}"
                            aria-label="Notifications"
                        >
                            <span class="topbar-action-label">Notifications</span>
                            @if (auth()->user()->unreadNotifications()->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ auth()->user()->unreadNotifications()->count() }}
                                </span>
                            @endif
                        </a>
                    @else
                        <a
                            class="btn btn-sm btn-outline-light position-relative"
                            href="{{ route('eleve.notifications') }}"
                            aria-label="Notifications"
                        >
                            <span class="topbar-action-label">Notifications</span>
                            @if (auth()->user()->unreadNotifications()->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ auth()->user()->unreadNotifications()->count() }}
                                </span>
                            @endif
                        </a>
                    @endif
                        @if (auth()->user()->avatarUrl())
                            <img
                                class="app-user-avatar"
                                src="{{ auth()->user()->avatarUrl() }}"
                                alt="Photo de {{ auth()->user()->name }}"
                            >
                        @else
                            <span class="app-user-avatar app-user-avatar-fallback" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif
                        <span class="app-user d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <form
                        method="POST"
                        action="{{ route('deconnexion') }}"
                        class="m-0"
                    >
                        @csrf
                        <button class="btn btn-sm btn-outline-light" type="submit">
                            <span class="topbar-action-label">Déconnexion</span>
                        </button>
                    </form>
                @else
                    <a class="btn btn-sm btn-outline-light" href="{{ route('connexion') }}">Connexion</a>
                @endauth
            </div>
        </div>
    </header>

    @include('layouts.partials.sidebar')

    <div class="app-main">
        <div class="app-content" id="contenu-principal">
            @yield('content')
        </div>
        <footer class="app-footer">
            <span>Institut JIKAZE · Gestion scolaire</span>
            @if (request()->routeIs('dashboard'))
                <span>Tableau de bord mis à jour à chaque consultation</span>
            @else
                <span>Kiwanja, Nord-Kivu</span>
            @endif
        </footer>
    </div>
</div>

<script
    src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
    crossorigin="anonymous"
></script>
</body>
</html>
