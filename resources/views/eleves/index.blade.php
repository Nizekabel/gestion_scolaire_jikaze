@extends('layouts.app')

@section('title')
Liste des élèves - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
            <h1 class="h2 mb-0">Gestion des élèves</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('eleves.create') }}">+ Inscrire un nouvel élève</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="filtres-eleves">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-eleves">Rechercher et filtrer</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('eleves.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label fw-semibold" for="recherche">Recherche</label>
                    <input
                        class="form-control"
                        type="text"
                        name="recherche"
                        id="recherche"
                        value="{{ $recherche }}"
                        placeholder="Matricule, nom ou prénom"
                    >
                </div>

                <div class="col-12 col-md-6 col-xl-2">
                    <label class="form-label fw-semibold" for="statut">Statut</label>
                    <select class="form-select" name="statut" id="statut">
                        <option value="">Tous les élèves</option>
                        <option value="1" {{ $statut === '1' ? 'selected' : '' }}>Actifs</option>
                        <option value="0" {{ $statut === '0' ? 'selected' : '' }}>Inactifs</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label fw-semibold" for="classe_id">Classe</label>
                    <select class="form-select" name="classe_id" id="classe_id">
                        <option value="">Toutes les classes</option>
                        @foreach ($classes as $classe)
                            <option value="{{ $classe->id }}" {{ (string) $classeId === (string) $classe->id ? 'selected' : '' }}>
                                {{ $classe->niveau->nom }}
                                @if ($classe->option)
                                    - {{ $classe->option->nom }}
                                @endif
                                - {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6 col-xl-2">
                    <label class="form-label fw-semibold" for="option_id">Option</label>
                    <select class="form-select" name="option_id" id="option_id">
                        <option value="">Toutes les options</option>
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}" {{ (string) $optionId === (string) $option->id ? 'selected' : '' }}>
                                {{ $option->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-xl-2 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Appliquer</button>
                    <a class="btn btn-outline-secondary" href="{{ route('eleves.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-eleves">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-eleves">Liste des élèves</h2>
        </div>
        <div class="card-body p-0">
            @if ($eleves->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Matricule</th>
                                <th scope="col">Nom</th>
                                <th scope="col">Postnom</th>
                                <th scope="col">Prénom</th>
                                <th scope="col">Sexe</th>
                                <th scope="col">Classe</th>
                                <th scope="col">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($eleves as $eleve)
                                <tr>
                                    <td>{{ $eleve->matricule }}</td>
                                    <th scope="row">
                                        <a class="link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="{{ route('eleves.show', $eleve->id) }}">
                                            {{ $eleve->nom }}
                                        </a>
                                    </th>
                                    <td>{{ $eleve->postnom }}</td>
                                    <td>{{ $eleve->prenom }}</td>
                                    <td>{{ $eleve->sexe }}</td>
                                    <td>{{ $eleve->classe->nom }}</td>
                                    <td>
                                        @if ($eleve->statut)
                                            <span class="badge text-bg-success">Actif</span>
                                        @else
                                            <span class="badge text-bg-secondary">Inactif</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $eleves->links() }}
                </div>
            @else
                <div class="alert alert-info m-4" role="status">Aucun élève trouvé.</div>
            @endif
        </div>
    </section>
</div>
@endsection
