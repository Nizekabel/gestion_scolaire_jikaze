@extends('layouts.app')

@section('title', 'Bulletins scolaires — Institut JIKAZE')

@push('page-styles')
    <link href="{{ asset('css/bulletin.css') }}?v={{ filemtime(public_path('css/bulletin.css')) }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 bulletin-page">
    <header class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Bulletins scolaires</h1>
            <p class="text-secondary mb-0">
                Consultez les résultats cumulés des élèves à partir des évaluations et notes enregistrées.
            </p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('cahiers_cotes.index') }}">
            Cahiers de côtes
        </a>
    </header>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            La sélection n’est pas valide. Vérifiez l’année scolaire et la classe.
        </div>
    @endif

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="selection-bulletin">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="selection-bulletin">Sélectionner une classe</h2>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('bulletins.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" for="annee_scolaire_id">Année scolaire</label>
                    <select class="form-select" name="annee_scolaire_id" id="annee_scolaire_id" required>
                        <option value="">Choisir une année</option>
                        @foreach ($annees as $annee)
                            <option
                                value="{{ $annee->id }}"
                                {{ $anneeChoisie?->id === $annee->id ? 'selected' : '' }}
                            >
                                {{ $annee->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" for="classe_id">Classe</label>
                    <select class="form-select" name="classe_id" id="classe_id" required>
                        <option value="">Choisir une classe</option>
                        @foreach ($classes as $classe)
                            <option
                                value="{{ $classe->id }}"
                                {{ $classeChoisie?->id === $classe->id ? 'selected' : '' }}
                            >
                                {{ $classe->niveau?->nom }} — {{ $classe->nom }}
                                @if ($classe->option)
                                    ({{ $classe->option->nom }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button class="btn btn-primary flex-grow-1" type="submit">Afficher</button>
                </div>
            </form>
        </div>
    </section>

    @if ($anneeChoisie && $classeChoisie)
        <section class="card border-0 shadow-sm" aria-labelledby="eleves-bulletin">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h5 mb-0" id="eleves-bulletin">
                        Élèves de {{ $classeChoisie->nom }} — {{ $anneeChoisie->nom }}
                    </h2>
                    <span class="badge text-bg-light border text-secondary">
                        {{ $inscriptions->count() }} inscription(s) active(s)
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($inscriptions->isEmpty())
                    <div class="alert alert-info m-4 mb-0" role="status">
                        Aucune inscription active n’a été trouvée pour cette classe et cette année scolaire.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Matricule</th>
                                    <th scope="col">Nom de l’élève</th>
                                    <th scope="col">Sexe</th>
                                    <th scope="col" class="text-end">Bulletin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inscriptions as $inscription)
                                    <tr>
                                        <td class="text-nowrap">{{ $inscription->eleve->matricule }}</td>
                                        <th scope="row" class="fw-semibold">
                                            {{ trim(implode(' ', array_filter([
                                                $inscription->eleve->nom,
                                                $inscription->eleve->postnom,
                                                $inscription->eleve->prenom,
                                            ]))) }}
                                        </th>
                                        <td>
                                            @if ($inscription->eleve->sexe === 'F')
                                                Féminin
                                            @elseif ($inscription->eleve->sexe === 'M')
                                                Masculin
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a
                                                class="btn btn-sm btn-primary"
                                                href="{{ route('bulletins.show', [$anneeChoisie, $classeChoisie, $inscription]) }}"
                                            >
                                                Voir / imprimer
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
