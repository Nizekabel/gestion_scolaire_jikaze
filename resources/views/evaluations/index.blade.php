@extends('layouts.app')

@section('title')
Gestion des évaluations - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Gestion des évaluations</h1>
            <p class="text-secondary mb-0">Liste des évaluations organisées par période, classe et matière.</p>
        </div>
        @if (auth()->user()->hasRole(\App\UserRole::Teacher))
            <a class="btn btn-primary" href="{{ route('evaluations.create') }}">Ajouter une évaluation</a>
        @else
            <a class="btn btn-primary" href="{{ route('evaluations.create') }}">Ajouter une évaluation</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="filtres-evaluations">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-evaluations">Recherche et filtres</h2>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('evaluations.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label fw-semibold" for="periode_scolaire_id">Période scolaire</label>
                    <select class="form-select" name="periode_scolaire_id" id="periode_scolaire_id">
                        <option value="">Toutes les périodes</option>
                        @foreach ($periodes as $periode)
                            <option value="{{ $periode->id }}" {{ request('periode_scolaire_id') == $periode->id ? 'selected' : '' }}>
                                {{ $periode->nom }} - {{ $periode->anneeScolaire->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label fw-semibold" for="classe_id">Classe</label>
                    <select class="form-select" name="classe_id" id="classe_id">
                        <option value="">Toutes les classes</option>
                        @foreach ($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label fw-semibold" for="matiere_id">Matière</label>
                    <select class="form-select" name="matiere_id" id="matiere_id">
                        <option value="">Toutes les matières</option>
                        @foreach ($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label fw-semibold" for="statut">Statut</label>
                    <select class="form-select" name="statut" id="statut">
                        <option value="">Tous les statuts</option>
                        <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="{{ route('evaluations.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-evaluations">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-evaluations">Évaluations enregistrées</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Titre</th>
                            <th scope="col">Type</th>
                            <th scope="col">Période</th>
                            <th scope="col">Classe</th>
                            <th scope="col">Matière</th>
                            <th scope="col">Date</th>
                            <th scope="col">Barème</th>
                            <th scope="col">Coefficient</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($evaluations as $evaluation)
                            <tr>
                                <th scope="row">{{ $evaluation->titre }}</th>
                                <td><span class="badge text-bg-light border text-secondary">{{ $evaluation->type }}</span></td>
                                <td>{{ $evaluation->periodeScolaire->nom }} ({{ $evaluation->periodeScolaire->anneeScolaire->nom }})</td>
                                <td>{{ $evaluation->classe->nom }}</td>
                                <td>{{ $evaluation->matiere->nom }}</td>
                                <td>{{ $evaluation->date_evaluation->format('d/m/Y') }}</td>
                                <td>{{ $evaluation->bareme }}</td>
                                <td>{{ $evaluation->coefficient }}</td>
                                <td>
                                    @if ($evaluation->statut)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('evaluations.show', $evaluation) }}">Voir</a>
                                        @if (! auth()->user()->hasRole(\App\UserRole::Teacher))
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('evaluations.edit', $evaluation) }}">Modifier</a>
                                            @if ($evaluation->statut)
                                                <form
                                                    action="{{ route('evaluations.destroy', $evaluation) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Voulez-vous désactiver cette évaluation ?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Désactiver</button>
                                                </form>
                                            @else
                                                <form action="{{ route('evaluations.activer', $evaluation) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="btn btn-sm btn-success" type="submit">Réactiver</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="10">Aucune évaluation n'est encore enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $evaluations->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
