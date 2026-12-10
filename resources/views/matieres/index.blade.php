@extends('layouts.app')

@section('title')
Gestion des matières - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Gestion des matières</h1>
            <p class="text-secondary mb-0">Configurez les matières et leur mode de cotation.</p>
        </div>
        @if (! auth()->user()->hasRole(\App\UserRole::Teacher))
            <a class="btn btn-primary" href="{{ route('matieres.create') }}">+ Ajouter une matière</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Une erreur est survenue :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="filtres-matieres">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-matieres">Recherche et filtres</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('matieres.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold" for="recherche">Recherche</label>
                    <input
                        class="form-control"
                        type="text"
                        name="recherche"
                        id="recherche"
                        placeholder="Code ou nom de matière"
                        value="{{ request('recherche') }}"
                    >
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold" for="statut">Statut</label>
                    <select class="form-select" name="statut" id="statut">
                        <option value="">Tous les statuts</option>
                        <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>Actives</option>
                        <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>Inactives</option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold" for="option_id">Option</label>
                    <select class="form-select" name="option_id" id="option_id">
                        <option value="">Toutes les options</option>
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}" {{ (string) request('option_id') === (string) $option->id ? 'selected' : '' }}>
                                {{ $option->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold" for="niveau_id">Niveau</label>
                    <select class="form-select" name="niveau_id" id="niveau_id">
                        <option value="">Tous les niveaux</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" {{ (string) request('niveau_id') === (string) $niveau->id ? 'selected' : '' }}>
                                {{ $niveau->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                    <a class="btn btn-outline-secondary" href="{{ route('matieres.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-matieres">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-matieres">Matières enregistrées</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Code</th>
                            <th scope="col">Nom de la matière</th>
                            <th scope="col">Description</th>
                            <th scope="col">Calcul des périodes</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($matieres as $matiere)
                            <tr>
                                <td>{{ $loop->iteration + ($matieres->currentPage() - 1) * $matieres->perPage() }}</td>
                                <td><span class="font-monospace">{{ $matiere->code }}</span></td>
                                <th scope="row">{{ $matiere->nom }}</th>
                                <td>{{ $matiere->description ?: '-' }}</td>
                                <td>
                                    @if ($matiere->conversion_sur_dix)
                                        <span class="badge text-bg-primary">Conversion sur 10</span>
                                    @else
                                        <span class="badge text-bg-light border text-secondary">Sans conversion sur 10</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($matiere->statut)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('matieres.show', $matiere->id) }}">Voir</a>
                                        @if (! auth()->user()->hasRole(\App\UserRole::Teacher))
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('matieres.edit', $matiere->id) }}">Modifier</a>
                                            @if ($matiere->statut)
                                                <form
                                                    action="{{ route('matieres.destroy', $matiere->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment désactiver cette matière ?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Désactiver</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="7">Aucune matière enregistrée pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $matieres->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
