@extends('layouts.app')

@section('title')
Espace comptable - Institut JIKAZE
@endsection

@push('page-styles')
    <link href="{{ asset('css/accounting.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 accounting-page">
    <div class="accounting-page-header">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace comptable</p>
        <h1 class="h2 mb-2">Gestion financière</h1>
        <p class="text-secondary mb-0">Accès limité aux opérations financières et aux reçus.</p>
    </div>

    <div class="accounting-kpi-grid mb-4">
        @foreach ([
            'Recettes du jour' => number_format((float) $recettesJour, 2, ',', ' ').' CDF',
            'Recettes de la semaine' => number_format((float) $recettesSemaine, 2, ',', ' ').' CDF',
            'Recettes du mois' => number_format((float) $recettesMois, 2, ',', ' ').' CDF',
            'Recettes de l’année scolaire' => number_format((float) $recettesAnnee, 2, ',', ' ').' CDF',
        ] as $label => $value)
            <div class="card accounting-kpi">
                <div class="card-body">
                    <span class="accounting-kpi-label">{{ $label }}</span>
                    <span class="accounting-kpi-value">{{ $value }}</span>
                </div>
            </div>
        @endforeach

        @foreach ([
            'Paiements enregistrés' => number_format($paiements, 0, ',', ' '),
            'Montant total payé' => number_format((float) $montantTotal, 2, ',', ' ').' CDF',
            'Élèves ayant payé' => number_format($elevesAyantPaye, 0, ',', ' '),
            'Élèves avec frais impayés' => number_format($elevesImpayes, 0, ',', ' '),
            'Tarifs actifs' => number_format($tarifsActifs, 0, ',', ' '),
            'Types de frais actifs' => number_format($typesActifs, 0, ',', ' '),
        ] as $label => $value)
            <div class="card accounting-kpi accounting-kpi-count">
                <div class="card-body">
                    <span class="accounting-kpi-label">{{ $label }}</span>
                    <span class="accounting-kpi-value">{{ $value }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-7">
            <section class="card accounting-panel h-100" aria-labelledby="situation-classe">
                <div class="card-header pt-3 pb-3 px-4">
                    <h2 class="h5 mb-0" id="situation-classe">Situation des paiements par classe</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Classe</th>
                                <th scope="col" class="text-end">À jour</th>
                                <th scope="col" class="text-end">Impayés</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($situationParClasse as $situation)
                                <tr>
                                    <th scope="row">{{ $situation['classe']->nom }}</th>
                                    <td class="text-end">{{ $situation['payes'] }}</td>
                                    <td class="text-end">{{ $situation['impayes'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-secondary py-4" colspan="3">Aucune inscription active.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="card accounting-panel h-100" aria-labelledby="operations-financieres">
                <div class="card-header pt-3 pb-3 px-4">
                    <h2 class="h5 mb-0" id="operations-financieres">Dernières opérations financières</h2>
                </div>
                <div>
                    @forelse ($dernieresOperations as $operation)
                        <div class="accounting-operation d-flex justify-content-between gap-3">
                            <div>
                                <strong>{{ $operation->inscription->eleve->nom }} {{ $operation->inscription->eleve->prenom }}</strong>
                                <div class="small text-secondary">{{ $operation->tarifFraisScolaire->typeFraisScolaire->nom }}</div>
                            </div>
                            <div class="text-end">
                                <strong>{{ number_format((float) $operation->montant_paye, 2, ',', ' ') }} {{ $operation->devise }}</strong>
                                <div class="small text-secondary">{{ $operation->date_paiement->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary py-4 px-3">Aucune opération enregistrée.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 accounting-actions">
        <a class="btn btn-primary" href="{{ route('paiements_frais_scolaires.index') }}">Paiements</a>
        <a class="btn btn-outline-primary" href="{{ route('tarifs_frais_scolaires.index') }}">Tarifs scolaires</a>
        <a class="btn btn-outline-primary" href="{{ route('carnet_recus.index') }}">Carnet des reçus</a>
        <a class="btn btn-outline-primary" href="{{ route('etats_financiers.index') }}">États financiers</a>
    </div>
</div>
@endsection
