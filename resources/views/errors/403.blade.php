@extends('layouts.app')

@section('title', 'Accès refusé | Institut JIKAZE')

@section('content')
    @php
        $user = auth()->user();
        $destination = route('accueil');

        if ($user?->is_active) {
            $destination = match ($user->role) {
                \App\UserRole::Administrator => route('dashboard'),
                \App\UserRole::Prefect => route('prefect.dashboard'),
                \App\UserRole::Secretary => route('secretary.dashboard'),
                \App\UserRole::Accountant => route('finance.dashboard'),
                \App\UserRole::Teacher => route('teacher.dashboard'),
                \App\UserRole::Student => $user->must_change_password
                    ? route('eleve.password.edit')
                    : route('eleve.dashboard'),
                default => route('accueil'),
            };
        }
    @endphp

    <div class="container-fluid py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-7 col-xl-6">
                <section class="card border-0 shadow-sm text-center">
                    <div class="card-body p-4 p-md-5">
                        <div class="display-1 fw-bold text-warning mb-2" aria-hidden="true">403</div>
                        <p class="text-uppercase small fw-bold text-primary mb-2">Accès protégé</p>
                        <h1 class="h2 mb-3">Accès refusé</h1>
                        <p class="text-secondary mb-4">
                            Votre compte ne dispose pas des autorisations nécessaires pour consulter cette page.
                            Vous pouvez retourner à votre espace ou changer de compte.
                        </p>

                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            <a class="btn btn-primary" href="{{ $destination }}">
                                {{ $user?->is_active ? 'Retourner à mon espace' : 'Retour à l’accueil' }}
                            </a>
                            @if ($user)
                                <form method="POST" action="{{ route('deconnexion') }}">
                                    @csrf
                                    <button class="btn btn-outline-secondary w-100" type="submit">
                                        Changer de compte
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
