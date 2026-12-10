@extends('layouts.app')

@section('title')
Modifier mon code personnel - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace élève</p>
        <h1 class="h2 mb-2">Modifier mon code personnel</h1>
        <p class="text-secondary mb-0">
            Vous devez choisir un nouveau code personnel avant d’accéder à vos résultats.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('eleve.password.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="current_password">Code personnel actuel</label>
                    <input
                        class="form-control"
                        id="current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password">Nouveau code personnel</label>
                    <input
                        class="form-control"
                        id="password"
                        name="password"
                        type="password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold" for="password_confirmation">Confirmation</label>
                    <input
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button class="btn btn-primary" type="submit">Enregistrer le nouveau code</button>
            </form>
        </div>
    </section>
</div>
@endsection
