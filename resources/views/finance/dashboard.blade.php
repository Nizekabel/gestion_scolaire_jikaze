@extends('layouts.app')

@section('title')
Espace comptable - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace comptable</p>
        <h1 class="h2 mb-2">Gestion financière</h1>
        <p class="text-secondary mb-0">Accès limité aux opérations financières et aux reçus.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Recettes du jour</div>
                    <div class="fs-4 fw-bold">{{ number_format((float) $recettesJour, 2, ',', ' ') }} CDF</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Recettes de la semaine</div>
                    <div class="fs-4 fw-bold">{{ number_format((float) $recettesSemaine, 2, ',', ' ') }} CDF</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Recettes du mois</div>
                    <div class="fs-4 fw-bold">{{ number_format((float) $recettesMois, 2, ',', ' ') }} CDF</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Recettes de l’année scolaire</div>
                    <div class="fs-4 fw-bold">{{ number_format((float) $recettesAnnee, 2, ',', ' ') }} CDF</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Paiements enregistrés</div>
                    <div class="fs-2 fw-bold">{{ number_format($paiements, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Montant total payé</div>
                    <div class="fs-2 fw-bold">{{ number_format((float) $montantTotal, 2, ',', ' ') }} CDF</div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="small text-secondary">Élèves ayant payé</div>
                            <div class="fs-2 fw-bold">{{ number_format($elevesAyantPaye, 0, ',', ' ') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="small text-secondary">Élèves avec frais impayés</div>
                            <div class="fs-2 fw-bold">{{ number_format($elevesImpayes, 0, ',', ' ') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12 col-xl-7">
                    <section class="card border-0 shadow-sm h-100" aria-labelledby="situation-classe">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h2 class="h5 mb-0" id="situation-classe">Situation des paiements par classe</h2>
                        </div>
                        <div class="card-body p-0">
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
                        </div>
                    </section>
                </div>

                <div class="col-12 col-xl-5">
                    <section class="card border-0 shadow-sm h-100" aria-labelledby="operations-financieres">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h2 class="h5 mb-0" id="operations-financieres">Dernières opérations financières</h2>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse ($dernieresOperations as $operation)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div>
                                            <strong>{{ $operation->inscription->eleve->nom }} {{ $operation->inscription->eleve->prenom }}</strong>
                                            <div class="small text-secondary">{{ $operation->tarifFraisScolaire->typeFraisScolaire->nom }}</div>
                                        </div>
                                        <div class="text-end">
                                            <strong>{{ number_format((float) $operation->montant_paye, 2, ',', ' ') }} {{ $operation->devise }}</strong>
                                            <div class="small text-secondary">{{ $operation->date_paiement->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-secondary py-4">Aucune opération enregistrée.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Tarifs actifs</div>
                    <div class="fs-2 fw-bold">{{ number_format($tarifsActifs, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Types de frais actifs</div>
                    <div class="fs-2 fw-bold">{{ number_format($typesActifs, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('paiements_frais_scolaires.index') }}">Paiements</a>
        <a class="btn btn-outline-primary" href="{{ route('tarifs_frais_scolaires.index') }}">Tarifs scolaires</a>
        <a class="btn btn-outline-primary" href="{{ route('carnet_recus.index') }}">Carnet des reçus</a>
        <a class="btn btn-outline-primary" href="{{ route('etats_financiers.index') }}">États financiers</a>
    </div>
</div>
@endsection
