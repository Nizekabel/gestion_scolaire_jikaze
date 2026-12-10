@extends('layouts.app')

@section('title')
Gestion des classes - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
            <h1 class="h2 mb-2">Gestion des classes</h1>
            <p class="text-secondary mb-0">Liste des classes enregistrées dans l'établissement.</p>
        </div>
        @if (! auth()->user()->hasRole(\App\UserRole::Teacher))
            <a class="btn btn-primary" href="{{ route('classes.create') }}">Ajouter une classe</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $erreur)
                <div>{{ $erreur }}</div>
            @endforeach
        </div>
    @endif

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="filtres-classes">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-classes">Recherche et filtres</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('classes.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="recherche">Nom de la classe</label>
                    <input class="form-control" type="text" name="recherche" id="recherche" value="{{ request('recherche') }}">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="niveau_id">Niveau</label>
                    <select class="form-select" name="niveau_id" id="niveau_id">
                        <option value="">Tous les niveaux</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                {{ $niveau->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="statut">Statut</label>
                    <select class="form-select" name="statut" id="statut">
                        <option value="">Tous</option>
                        <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                    <a class="btn btn-outline-secondary" href="{{ route('classes.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-classes">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-classes">Liste des classes ({{ $classes->total() }})</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Nom de la classe</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">Option</th>
                            <th scope="col">Inscriptions</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $classe)
                            <tr>
                                <td>{{ $classes->firstItem() + $loop->index }}</td>
                                <th scope="row">{{ $classe->nom }}</th>
                                <td>{{ $classe->niveau->nom ?? 'Non défini' }}</td>
                                <td>{{ $classe->option->nom ?? 'Aucune option' }}</td>
                                <td>{{ $classe->inscriptions_count }}</td>
                                <td>
                                    @if ($classe->statut)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('classes.show', $classe) }}">Voir</a>
                                        @if (! auth()->user()->hasRole(\App\UserRole::Teacher))
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('classes.edit', $classe) }}">Modifier</a>

                                            @if ($classe->statut)
                                                <form action="{{ route('classes.destroy', $classe) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        class="btn btn-sm btn-outline-danger"
                                                        type="submit"
                                                        onclick="return confirm('Voulez-vous vraiment désactiver cette classe ?')"
                                                    >
                                                        Désactiver
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('classes.activer', $classe) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        class="btn btn-sm btn-success"
                                                        type="submit"
                                                        onclick="return confirm('Voulez-vous réactiver cette classe ?')"
                                                    >
                                                        Réactiver
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="7">Aucune classe trouvée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $classes->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
