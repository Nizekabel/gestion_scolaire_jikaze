@extends('layouts.app')

@section('title')
Mon profil - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace élève</p>
        <h1 class="h2 mb-2">Mon profil</h1>
        <p class="text-secondary mb-0">Vos informations personnelles et scolaires.</p>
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

    <section class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-wrap align-items-center gap-4">
            @if ($user->avatarUrl())
                <img class="profile-avatar" src="{{ $user->avatarUrl() }}" alt="Photo de {{ $eleve->prenom }}">
            @else
                <span class="profile-avatar profile-avatar-fallback" aria-hidden="true">
                    {{ strtoupper(substr($eleve->prenom ?: $eleve->nom, 0, 1)) }}
                </span>
            @endif
            <form
                class="flex-grow-1"
                method="POST"
                action="{{ route('eleve.avatar.update') }}"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')
                <label class="form-label fw-semibold" for="student-avatar">Photo de profil</label>
                <input
                    class="form-control"
                    id="student-avatar"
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

    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0">Informations personnelles</h2>
        </div>
        <div class="card-body p-4">
            <dl class="row mb-0">
                <dt class="col-sm-4">Nom complet</dt>
                <dd class="col-sm-8">{{ trim($eleve->nom.' '.$eleve->postnom.' '.$eleve->prenom) }}</dd>
                <dt class="col-sm-4">Matricule</dt>
                <dd class="col-sm-8">{{ $eleve->matricule }}</dd>
                <dt class="col-sm-4">Rôle</dt>
                <dd class="col-sm-8">{{ $user->role->label() }}</dd>
                <dt class="col-sm-4">Adresse e-mail</dt>
                <dd class="col-sm-8">{{ $user->email }}</dd>
                <dt class="col-sm-4">Téléphone</dt>
                <dd class="col-sm-8">{{ $eleve->telephone ?: 'Non renseigné' }}</dd>
                <dt class="col-sm-4">Classe actuelle</dt>
                <dd class="col-sm-8">{{ $inscription?->classe->nom ?? 'Aucune inscription active' }}</dd>
                <dt class="col-sm-4">Année scolaire</dt>
                <dd class="col-sm-8">{{ $inscription?->anneeScolaire->nom ?? 'Aucune année active' }}</dd>
                <dt class="col-sm-4">Dernière connexion</dt>
                <dd class="col-sm-8">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Jamais' }}</dd>
            </dl>

            <a class="btn btn-primary mt-3" href="{{ route('eleve.password.edit') }}">Modifier mon code personnel</a>
        </div>
    </section>
</div>
@endsection
