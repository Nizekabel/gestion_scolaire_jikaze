@extends('layouts.app')

@section('title')
Gestion des utilisateurs - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Administration</p>
            <h1 class="h2 mb-2">Gestion des utilisateurs</h1>
            <p class="text-secondary mb-0">Créez les comptes et contrôlez leurs rôles et leurs accès.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('users.create') }}">+ Ajouter un utilisateur</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="filtres-utilisateurs">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-utilisateurs">Recherche et filtres</h2>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('users.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" for="identite">Identité</label>
                    <input
                        class="form-control"
                        type="search"
                        id="identite"
                        name="identite"
                        value="{{ request('identite') }}"
                        placeholder="Nom ou e-mail"
                        maxlength="255"
                    >
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold" for="identifiant">Identifiant</label>
                    <input
                        class="form-control"
                        type="search"
                        id="identifiant"
                        name="identifiant"
                        value="{{ request('identifiant') }}"
                        placeholder="Nom d’utilisateur ou matricule"
                        maxlength="255"
                    >
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold" for="role">Rôle</label>
                    <select class="form-select" id="role" name="role">
                        <option value="">Tous les rôles</option>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" @selected(request('role') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary w-100" type="submit">Rechercher</button>
                    <a class="btn btn-outline-secondary w-100" href="{{ route('users.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-utilisateurs">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-utilisateurs">Comptes enregistrés</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Identifiant</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Rôle</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Dernière connexion</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <th scope="row">{{ $user->name }}</th>
                                <td>{{ $user->username ?: '-' }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->label() }}</td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge text-bg-success">Actif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactif</span>
                                    @endif
                                </td>
                                <td>{{ $user->last_login_at?->format('d/m/Y H:i') ?: 'Jamais' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('users.edit', $user) }}">
                                            Modifier
                                        </a>
                                        @if ($user->role === \App\UserRole::Teacher)
                                            <a
                                                class="btn btn-sm btn-outline-primary"
                                                href="{{ route('users.edit', $user) }}#affectations-enseignant"
                                            >
                                                Affecter les cours et classes
                                            </a>
                                        @endif
                                        <form
                                            method="POST"
                                            action="{{ route('users.status.update', $user) }}"
                                            onsubmit="return confirm('{{ $user->is_active ? 'Voulez-vous désactiver ce compte ?' : 'Voulez-vous activer ce compte ?' }}');"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ $user->is_active ? '0' : '1' }}">
                                            <button
                                                class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                type="submit"
                                                @disabled($user->is(auth()->user()) && $user->is_active)
                                            >
                                                {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="7">Aucun utilisateur enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $users->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
