@extends('layouts.app')

@section('title')
Mon profil - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Mon compte</p>
        <h1 class="h2 mb-2">Mon profil</h1>
        <p class="text-secondary mb-0">Modifiez vos informations personnelles et votre mot de passe.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12">
            <section class="card border-0 shadow-sm">
                <div class="card-body p-4 d-flex flex-wrap align-items-center gap-4">
                    @if ($user->avatarUrl())
                        <img class="profile-avatar" src="{{ $user->avatarUrl() }}" alt="Photo de {{ $user->name }}">
                    @else
                        <span class="profile-avatar profile-avatar-fallback" aria-hidden="true">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    @endif
                    <form
                        class="flex-grow-1"
                        method="POST"
                        action="{{ route('profile.avatar.update') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')
                        <label class="form-label fw-semibold" for="staff-avatar">Photo de profil</label>
                        <input
                            class="form-control"
                            id="staff-avatar"
                            name="avatar"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            required
                        >
                        <div class="form-text">JPEG, PNG ou WebP, 2 Mo maximum.</div>
                        <button class="btn btn-outline-primary mt-3" type="submit">Téléverser la photo</button>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-7">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0">Informations personnelles</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="name">Nom complet</label>
                            <input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="username">Identifiant</label>
                            <input class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="email">Adresse e-mail</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <span class="form-label fw-semibold">Rôle</span>
                            <div>
                                <span class="badge text-bg-primary">{{ $user->role->label() }}</span>
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit">Enregistrer le profil</button>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0">Modifier le mot de passe</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="current_password">Mot de passe actuel</label>
                            <input class="form-control" id="current_password" name="current_password" type="password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="password">Nouveau mot de passe</label>
                            <input class="form-control" id="password" name="password" type="password" minlength="8" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="password_confirmation">Confirmation</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
                        </div>

                        <button class="btn btn-warning" type="submit">Modifier le mot de passe</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
