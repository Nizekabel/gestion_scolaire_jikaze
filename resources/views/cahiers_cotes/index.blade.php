@extends('layouts.app')

@section('title')
Cahiers de côtes — Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Cahiers de côtes</h1>
            <p class="text-secondary mb-0">
                Choisissez une année et une classe pour consulter les matières qui leur sont affectées.
            </p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('bulletins.index') }}">
            Consulter les bulletins
        </a>
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="selection-cahier">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="selection-cahier">Sélectionner un cahier</h2>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('cahiers_cotes.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="annee_scolaire_id">Année scolaire</label>
                    <select class="form-select" name="annee_scolaire_id" id="annee_scolaire_id" required>
                        <option value="">Choisir une année</option>
                        @foreach ($annees as $annee)
                            <option value="{{ $annee->id }}" {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                                {{ $annee->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="classe_id">Classe</label>
                    <select class="form-select" name="classe_id" id="classe_id" required>
                        <option value="">Choisir une classe</option>
                        @foreach ($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="matiere_id">Matière <span class="text-secondary fw-normal">(facultatif)</span></label>
                    <select class="form-select" name="matiere_id" id="matiere_id">
                        <option value="">Toutes les matières affectées</option>
                        @foreach ($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Afficher les cahiers</button>
                    <a class="btn btn-outline-secondary" href="{{ route('cahiers_cotes.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    @if ($anneeChoisie && $classeChoisie)
        <section class="card border-0 shadow-sm" aria-labelledby="cahiers-disponibles">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h5 mb-0" id="cahiers-disponibles">
                        Cahiers de {{ $classeChoisie->nom }} — {{ $anneeChoisie->nom }}
                    </h2>
                    <span class="badge rounded-pill text-bg-light border text-secondary">
                        {{ $cahiers->count() }} matière(s)
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($cahiers->isEmpty())
                    <div class="alert alert-info m-4 mb-0" role="status">
                        Aucune matière affectée ne correspond à cette sélection.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Matière</th>
                                    <th scope="col">Mode de calcul des périodes</th>
                                    <th scope="col" class="text-end">Cahier</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cahiers as $matiere)
                                    <tr>
                                        <th scope="row" class="fw-semibold">{{ $matiere->nom }}</th>
                                        <td>
                                            @if ($matiere->conversion_sur_dix)
                                                <span class="badge text-bg-primary">Conversion sur 10</span>
                                            @else
                                                <span class="badge text-bg-secondary">Sans conversion sur 10</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-primary" href="{{ route('cahiers_cotes.show', [$anneeChoisie, $classeChoisie, $matiere]) }}">
                                                Ouvrir le cahier
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    @endif
</div>
@endsection
