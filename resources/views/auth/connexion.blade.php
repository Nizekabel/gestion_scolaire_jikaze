@extends('layouts.public')

@section('title')
Connexion à l’administration | Institut JIKAZE
@endsection

@section('content')
<main class="public-main">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card public-card">
                    <div class="card-body p-4 p-lg-5">
                        <p class="text-uppercase small fw-bold text-primary mb-2">Espace sécurisé</p>
                        <h1 class="h2 fw-bold mb-2">Connexion à l’administration</h1>
                        <p class="text-secondary mb-4">
                            Identifiez-vous pour accéder aux outils de gestion de l’Institut JIKAZE.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $erreur)
                                    <div>{{ $erreur }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('connexion.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="login">Nom d’utilisateur ou e-mail</label>
                                <input
                                    class="form-control"
                                    id="login"
                                    name="login"
                                    type="text"
                                    value="{{ old('login') }}"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="password">Mot de passe</label>
                                <input
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                                <label class="form-check-label" for="remember">Rester connecté</label>
                            </div>

                            <button class="btn btn-primary w-100 fw-semibold" type="submit">
                                Se connecter
                            </button>
                        </form>

                        <p class="text-center small text-secondary mt-4 mb-0">
                            Élève ?
                            <a href="{{ route('eleve.login') }}">Accéder à l’espace élève</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
