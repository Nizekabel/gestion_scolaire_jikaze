@extends('layouts.app')

@section('title')
Paiements des frais scolaires - Institut JIKAZE
@endsection

@push('page-styles')
    <link href="{{ asset('css/accounting.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 accounting-page-header accounting-actions">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Finances</p>
            <h1 class="h2 mb-0">Paiements des frais scolaires</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('paiements_frais_scolaires.create') }}">Enregistrer un nouveau paiement</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <section class="card accounting-panel accounting-form-card mb-4" aria-labelledby="filtres-paiements">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-paiements">Recherche et filtres financiers</h2>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('paiements_frais_scolaires.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="annee_scolaire_id">Année scolaire</label>
                    <select class="form-select" id="annee_scolaire_id" name="annee_scolaire_id">
                        <option value="">Toutes les années</option>
                        @foreach ($annees as $annee)
                            <option value="{{ $annee->id }}" @selected((string) request('annee_scolaire_id') === (string) $annee->id)>
                                {{ $annee->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="classe_id">Classe</label>
                    <select class="form-select" id="classe_id" name="classe_id">
                        <option value="">Toutes les classes</option>
                        @foreach ($classes as $classe)
                            <option value="{{ $classe->id }}" @selected((string) request('classe_id') === (string) $classe->id)>
                                {{ $classe->nom }} — {{ $classe->niveau?->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="eleve_id">Élève</label>
                    <select class="form-select" id="eleve_id" name="eleve_id">
                        <option value="">Tous les élèves</option>
                        @foreach ($eleves as $eleve)
                            <option value="{{ $eleve->id }}" @selected((string) request('eleve_id') === (string) $eleve->id)>
                                {{ $eleve->matricule }} — {{ trim($eleve->nom.' '.$eleve->postnom.' '.$eleve->prenom) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="type_frais_scolaire_id">Type de frais</label>
                    <select class="form-select" id="type_frais_scolaire_id" name="type_frais_scolaire_id">
                        <option value="">Tous les types</option>
                        @foreach ($typesFrais as $type)
                            <option value="{{ $type->id }}" @selected((string) request('type_frais_scolaire_id') === (string) $type->id)>
                                {{ $type->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="periodicite">Période / périodicité</label>
                    <select class="form-select" id="periodicite" name="periodicite">
                        <option value="">Toutes les périodicités</option>
                        @foreach ([ 'annuelle' => 'Annuelle', 'unique' => 'Unique', 'trimestrielle' => 'Trimestrielle', 'mensuelle' => 'Mensuelle' ] as $value => $label)
                            <option value="{{ $value }}" @selected(request('periodicite') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold" for="date_debut">Du</label>
                    <input class="form-control" type="date" id="date_debut" name="date_debut" value="{{ request('date_debut') }}">
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold" for="date_fin">Au</label>
                    <input class="form-control" type="date" id="date_fin" name="date_fin" value="{{ request('date_fin') }}">
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                    <a class="btn btn-outline-secondary" href="{{ route('paiements_frais_scolaires.index') }}">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card accounting-panel accounting-table-card" aria-labelledby="liste-paiements">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-paiements">Historique des paiements</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Numéro du reçu</th>
                            <th scope="col">Élève</th>
                            <th scope="col">Type de frais</th>
                            <th scope="col">Degré / Niveau</th>
                            <th scope="col">Année scolaire</th>
                            <th scope="col">Montant payé</th>
                            <th scope="col">Date de paiement</th>
                            <th scope="col">Mode de paiement</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paiements as $paiement)
                            <tr>
                                <td>{{ $loop->iteration + ($paiements->currentPage() - 1) * $paiements->perPage() }}</td>
                                <th scope="row">{{ $paiement->numero_recu }}</th>
                                <td>
                                    {{ $paiement->inscription->eleve->nom }}
                                    {{ $paiement->inscription->eleve->postnom }}
                                    {{ $paiement->inscription->eleve->prenom }}
                                </td>
                                <td>{{ $paiement->tarifFraisScolaire->typeFraisScolaire->nom }}</td>
                                <td>{{ $paiement->tarifFraisScolaire->niveau->nom }}</td>
                                <td>{{ $paiement->inscription->anneeScolaire->nom }}</td>
                                <td class="text-nowrap">
                                    <span class="fw-semibold">{{ number_format($paiement->montant_paye, 2, ',', ' ') }}</span>
                                    {{ $paiement->devise }}
                                </td>
                                <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                                <td>
                                    @if ($paiement->mode_paiement === 'especes')
                                        Espèces
                                    @elseif ($paiement->mode_paiement === 'banque')
                                        Banque
                                    @elseif ($paiement->mode_paiement === 'mobile_money')
                                        Mobile Money
                                    @endif
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('paiements_frais_scolaires.show', $paiement) }}">
                                        Voir le reçu
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="10">Aucun paiement enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $paiements->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
