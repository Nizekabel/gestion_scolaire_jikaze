@extends('layouts.public')

@section('title')
Connexion élève | Institut JIKAZE
@endsection

@section('content')
<main class="public-main">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card public-card">
                    <div class="card-body p-4 p-lg-5">
                        <p class="text-uppercase small fw-bold text-primary mb-2">Espace élève</p>
                        <h1 class="h2 fw-bold mb-2">Connexion avec votre matricule</h1>
                        <p class="text-secondary mb-4">
                            Utilisez le code personnel qui vous a été remis par l’administration.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('eleve.login.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="matricule">Matricule</label>
                                <input
                                    class="form-control"
                                    id="matricule"
                                    name="matricule"
                                    type="text"
                                    value="{{ old('matricule') }}"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold" for="password">Code personnel</label>
                                <input
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>

                            <button class="btn btn-primary w-100 fw-semibold" type="submit">
                                Se connecter
                            </button>
                        </form>

                        <p class="text-center small text-secondary mt-4 mb-0">
                            <a href="{{ route('connexion') }}">Connexion du personnel</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
