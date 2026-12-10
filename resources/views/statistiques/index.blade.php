@extends('layouts.app')

@section('title')
Statistiques scolaires - Institut JIKAZE
@endsection

@push('page-styles')
<style>
    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        .statistiques-page {
            font-size: 11pt;
        }

        .statistiques-page .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .statistiques-page .table-responsive {
            overflow: visible;
        }

        .statistiques-page table {
            width: 100% !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-2 statistiques-page">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Rapports</p>
            <h1 class="h2 mb-2">Statistiques scolaires</h1>
            <p class="text-secondary mb-0">Vue d’ensemble des effectifs et de leur répartition.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if ($anneeScolaire)
                <span class="badge rounded-pill text-bg-primary fs-6">{{ $anneeScolaire->nom }}</span>
            @endif
            <button
                class="btn btn-primary d-print-none"
                type="button"
                onclick="window.print()"
            >
                Imprimer les statistiques
            </button>
        </div>
    </div>

    @if ($anneeScolaire)
        <div class="alert alert-info d-flex align-items-center gap-2" role="status">
            <span class="badge text-bg-primary">Année active</span>
            <strong>{{ $anneeScolaire->nom }}</strong>
        </div>
    @else
        <div class="alert alert-warning" role="alert">
            Aucune année scolaire n'est actuellement active. Les statistiques d'inscriptions sont indisponibles.
        </div>
    @endif

    <section class="mb-4" aria-labelledby="indicateurs-statistiques">
        <h2 class="h5 mb-3" id="indicateurs-statistiques">Indicateurs clés</h2>
        <div class="row g-3">
            <div class="col-6 col-xl-3">
                <article class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary mb-2">Nombre total d'élèves</div>
                        <div class="fs-2 fw-bold text-primary">{{ number_format($totalEleves, 0, ',', ' ') }}</div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary mb-2">Inscriptions actives</div>
                        <div class="fs-2 fw-bold text-success">{{ number_format($totalInscriptions, 0, ',', ' ') }}</div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary mb-2">Filles inscrites</div>
                        <div class="fs-2 fw-bold text-danger">{{ number_format($filles, 0, ',', ' ') }}</div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary mb-2">Garçons inscrits</div>
                        <div class="fs-2 fw-bold text-info">{{ number_format($garcons, 0, ',', ' ') }}</div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="mb-4" aria-labelledby="graphiques-statistiques">
        <div class="mb-3">
            <h2 class="h5 mb-1" id="graphiques-statistiques">Graphiques de répartition</h2>
            <p class="small text-secondary mb-0">Les barres comparent les effectifs; le pourcentage indique la part du total représenté.</p>
        </div>
        <div class="row g-3">
            <x-statistiques.bar-chart
                class="col-12 col-lg-6"
                title="Inscriptions par sexe"
                :items="$graphiqueSexe"
            />
            <x-statistiques.bar-chart
                class="col-12 col-lg-6"
                title="Élèves par niveau"
                :items="$graphiqueNiveaux"
            />
            <x-statistiques.bar-chart
                class="col-12 col-lg-6"
                title="Élèves par option"
                :items="$graphiqueOptions"
            />
            <x-statistiques.bar-chart
                class="col-12 col-lg-6"
                title="Répartition par âge"
                :items="$graphiqueAges"
                description="Âges calculés à partir des dates de naissance renseignées."
            />
            <x-statistiques.bar-chart
                class="col-12"
                title="Classes avec les plus grands effectifs"
                :items="$graphiqueClasses"
                description="Les 10 premiers effectifs sont affichés; le tableau ci-dessous contient toutes les classes."
            />
        </div>
    </section>

    <section class="mb-4" aria-labelledby="repartitions-detaillees">
        <h2 class="h5 mb-3" id="repartitions-detaillees">Répartitions détaillées</h2>
        <div class="row g-3">
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h6 fw-bold mb-0">Répartition par niveau</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Niveau</th>
                                        <th scope="col" class="text-end">Nombre d'élèves</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($repartitionNiveaux as $ligne)
                                        <tr>
                                            <th scope="row">{{ $ligne->niveau }}</th>
                                            <td class="text-end">{{ $ligne->total }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center text-secondary py-4" colspan="2">Aucune donnée disponible.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h6 fw-bold mb-0">Répartition par option</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Option</th>
                                        <th scope="col" class="text-end">Nombre d'élèves</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($repartitionOptions as $ligne)
                                        <tr>
                                            <th scope="row">{{ $ligne->option }}</th>
                                            <td class="text-end">{{ $ligne->total }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center text-secondary py-4" colspan="2">Aucune donnée disponible.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>

    <section class="mb-4" aria-labelledby="repartition-classes">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h2 class="h5 mb-0" id="repartition-classes">Répartition des élèves par classe</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Niveau</th>
                                <th scope="col">Classe</th>
                                <th scope="col" class="text-end">Nombre d'élèves</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($repartitionClasses as $ligne)
                                <tr>
                                    <td>{{ $ligne->niveau }}</td>
                                    <th scope="row">{{ $ligne->classe }}</th>
                                    <td class="text-end">{{ $ligne->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-secondary py-4" colspan="3">Aucune donnée disponible.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="homogeneite-ages">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h2 class="h5 mb-1" id="homogeneite-ages">Homogénéité des âges par classe</h2>
                <p class="small text-secondary mb-0">Les âges sont calculés à partir des dates de naissance, à la date du jour.</p>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Classe</th>
                                @foreach ($agesDisponibles as $age)
                                    <th scope="col" class="text-end">{{ $age }} ans</th>
                                @endforeach
                                <th scope="col" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalGeneral = 0;
                                $totauxParAge = [];
                            @endphp

                            @forelse ($repartitionClasses as $classe)
                                @php
                                    $totalClasse = 0;
                                @endphp

                                <tr>
                                    <th scope="row">{{ $classe->niveau }} {{ $classe->classe }}</th>
                                    @foreach ($agesDisponibles as $age)
                                        @php
                                            $effectif = $homogeneiteAges
                                                ->where('niveau', $classe->niveau)
                                                ->where('classe', $classe->classe)
                                                ->where('age', $age)
                                                ->sum('total');

                                            $totalClasse += $effectif;
                                            $totauxParAge[$age] = ($totauxParAge[$age] ?? 0) + $effectif;
                                        @endphp
                                        <td class="text-end">{{ $effectif }}</td>
                                    @endforeach
                                    <td class="text-end fw-bold">{{ $totalClasse }}</td>
                                </tr>

                                @php
                                    $totalGeneral += $totalClasse;
                                @endphp
                            @empty
                                <tr>
                                    <td class="text-center text-secondary py-4" colspan="{{ $agesDisponibles->count() + 2 }}">
                                        Aucune donnée disponible.
                                    </td>
                                </tr>
                            @endforelse

                            @if ($repartitionClasses->isNotEmpty())
                                <tr class="table-light">
                                    <th scope="row">Total général</th>
                                    @foreach ($agesDisponibles as $age)
                                        <th class="text-end">{{ $totauxParAge[$age] ?? 0 }}</th>
                                    @endforeach
                                    <th class="text-end">{{ $totalGeneral }}</th>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
