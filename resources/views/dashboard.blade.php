@extends('layouts.app')

@section('title')
Tableau de bord | Institut JIKAZE
@endsection

@push('page-styles')
<style>
        :root {
            --jikaze-navy: #123c5a;
            --jikaze-blue: #1d5b82;
            --jikaze-teal: #18a999;
            --jikaze-ink: #203449;
            --jikaze-surface: #fff;
            --jikaze-surface-soft: #edf4f8;
        }

        [data-bs-theme="dark"] {
            color-scheme: dark;
            --jikaze-ink: #e6edf5;
            --jikaze-surface: #182432;
            --jikaze-surface-soft: #223447;
        }

        .dashboard-shell,
        .dashboard-shell * {
            font-family: var(--bs-body-font-family, system-ui, sans-serif) !important;
        }

        .dashboard-shell {
            max-width: 1440px;
            color: var(--jikaze-ink);
        }

        .welcome-panel {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 1.25rem;
            background: linear-gradient(115deg, var(--jikaze-navy), var(--jikaze-blue));
            color: #fff;
            box-shadow: 0 12px 30px rgba(18, 60, 90, .13);
        }

        .welcome-panel::after {
            position: absolute;
            right: -58px;
            bottom: -132px;
            width: 310px;
            height: 310px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(255, 255, 255, .035), 0 0 0 72px rgba(255, 255, 255, .025);
            content: "";
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            color: #b7eee5;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .academic-year-chip {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 999px;
            background: rgba(255, 255, 255, .1);
            padding: .5rem .85rem;
            color: white;
            font-size: .875rem;
        }

        .metric-card,
        .module-card,
        .management-card {
            height: 100%;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .metric-card:hover,
        .module-card:hover,
        .management-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .75rem 1.5rem rgba(30, 55, 80, .12) !important;
        }

        .metric-card {
            position: relative;
            overflow: hidden;
        }

        .metric-card::before {
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--metric-color, var(--jikaze-teal));
            content: "";
        }

        .module-icon {
            display: grid;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            place-items: center;
            border-radius: 14px;
            background: color-mix(in srgb, var(--icon-color) 12%, var(--jikaze-surface));
            color: var(--icon-color);
            font-size: .8rem;
            font-weight: 800;
            letter-spacing: .04em;
        }

        .module-arrow {
            color: #9aa8b6;
            font-size: 1.25rem;
            transition: transform .18s ease;
        }

        .module-card:hover .module-arrow {
            transform: translateX(4px);
            color: var(--jikaze-blue);
        }

        .management-initials {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 11px;
            background: var(--jikaze-surface-soft);
            color: var(--jikaze-blue);
            font-size: .72rem;
            font-weight: 800;
        }

        .btn-jikaze {
            border-color: var(--jikaze-teal);
            background: var(--jikaze-teal);
            color: #fff;
        }

        .btn-jikaze:hover,
        .btn-jikaze:focus {
            border-color: #128c7f;
            background: #128c7f;
            color: #fff;
        }

        [data-bs-theme="dark"] .metric-card:hover,
        [data-bs-theme="dark"] .module-card:hover,
        [data-bs-theme="dark"] .management-card:hover {
            box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .3) !important;
        }

        [data-bs-theme="dark"] .text-bg-light {
            background-color: var(--jikaze-surface-soft) !important;
            color: var(--jikaze-ink) !important;
        }

        @media (max-width: 575.98px) {
            .welcome-panel .card-body {
                padding: 1.5rem !important;
            }

        }
    </style>
@endpush

@section('content')
<main class="container dashboard-shell py-4 py-lg-5">
    <section class="card welcome-panel border-0 shadow-sm mb-4 mb-lg-5">
        <div class="card-body welcome-content p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="eyebrow mb-2">Espace de gestion scolaire</div>
                    <h1 class="display-6 fw-bold mb-2">
                        Bonjour{{ auth()->check() ? ', ' . auth()->user()->name : '' }} 👋
                    </h1>
                    <p class="mb-0 opacity-75">
                        Retrouvez en un seul endroit les outils de suivi des élèves,
                        des classes et des résultats de l’Institut JIKAZE.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="academic-year-chip mb-3">
                        <span class="badge rounded-pill bg-success p-1" aria-hidden="true">&nbsp;</span>
                        @if ($anneeActive)
                            Année active : <strong>{{ $anneeActive->nom }}</strong>
                        @else
                            Aucune année scolaire active
                        @endif
                    </div>
                    <div>
                        <a class="btn btn-jikaze fw-semibold" href="{{ route('cahiers_cotes.index') }}">
                            Ouvrir les cahiers de côtes
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (! $anneeActive)
        <div class="alert alert-warning d-flex align-items-start gap-2 mb-4" role="alert">
            <span class="fw-bold" aria-hidden="true">!</span>
            <div>
                <strong>Aucune année scolaire active.</strong>
                Les compteurs annuels sont à zéro. Vous pouvez choisir ou activer une année dans
                <a href="{{ route('annees_scolaires.index') }}" class="alert-link">la gestion des années scolaires</a>.
            </div>
        </div>
    @endif

    <section class="mb-4 mb-lg-5" aria-labelledby="indicateurs-titre">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1" id="indicateurs-titre">En un coup d’œil</h2>
                <p class="text-secondary small mb-0">Résumé des données actuellement enregistrées.</p>
            </div>
            @if ($anneeActive)
                <span class="badge rounded-pill text-bg-light border text-secondary">
                    {{ $anneeActive->nom }}
                </span>
            @endif
        </div>
        <div class="row g-3">
            @foreach ($indicateurs as $indicateur)
                <div class="col-6 col-xl">
                    <article class="card border-0 shadow-sm metric-card" style="--metric-color: var(--bs-{{ $indicateur['couleur'] }});">
                        <div class="card-body p-3 p-lg-4">
                            <div class="small fw-semibold text-secondary mb-2">{{ $indicateur['label'] }}</div>
                            <div class="h3 fw-bold mb-2">
                                {{ number_format((float) $indicateur['valeur'], $indicateur['monnaie'] ?? false ? 2 : 0, ',', ' ') }}
                                @if ($indicateur['monnaie'] ?? false)
                                    CDF
                                @endif
                            </div>
                            <div class="small text-secondary">{{ $indicateur['detail'] }}</div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mb-4 mb-lg-5" aria-labelledby="operations-titre">
        <div class="mb-3">
            <h2 class="h5 fw-bold mb-1" id="operations-titre">Activité récente</h2>
            <p class="text-secondary small mb-0">Dernières opérations et connexions enregistrées.</p>
        </div>
        <div class="row g-3">
            <div class="col-12 col-xl-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h6 mb-0">Dernières opérations</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Date</th>
                                        <th scope="col">Utilisateur</th>
                                        <th scope="col">Module</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dernieresOperations as $operation)
                                        <tr>
                                            <td>{{ $operation->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{{ $operation->user?->name ?? 'Système' }}</td>
                                            <td>{{ $operation->module }}</td>
                                            <td>{{ $operation->action }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center text-secondary py-4" colspan="4">Aucune opération.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h3 class="h6 mb-0">Dernières connexions</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse ($dernieresConnexions as $connexion)
                            <div class="list-group-item d-flex justify-content-between gap-3">
                                <div>
                                    <strong>{{ $connexion->name }}</strong>
                                    <div class="small text-secondary">{{ $connexion->role->label() }}</div>
                                </div>
                                <small class="text-secondary text-nowrap">{{ $connexion->last_login_at->format('d/m/Y H:i') }}</small>
                            </div>
                        @empty
                            <div class="list-group-item text-center text-secondary py-4">Aucune connexion enregistrée.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4 mb-lg-5" aria-labelledby="alertes-titre">
        <div class="mb-3">
            <h2 class="h5 fw-bold mb-1" id="alertes-titre">Alertes système</h2>
            <p class="text-secondary small mb-0">Informations nécessitant l’attention de l’administrateur.</p>
        </div>
        <div class="row g-3">
            <div class="col-12 col-xl-7">
                @forelse ($alertes as $alerte)
                    <div class="alert alert-{{ $alerte['niveau'] }}" role="alert">{{ $alerte['message'] }}</div>
                @empty
                    <div class="alert alert-success" role="status">Aucune alerte système.</div>
                @endforelse
            </div>
            <div class="col-12 col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <span class="small text-secondary">Dernière sauvegarde</span>
                        <strong class="d-block mt-1">
                            {{ $derniereSauvegarde?->completed_at?->format('d/m/Y H:i') ?? 'Aucune sauvegarde' }}
                        </strong>
                        <span class="badge mt-2 {{ $derniereSauvegarde?->statut === 'reussie' ? 'text-bg-success' : 'text-bg-danger' }}">
                            {{ $derniereSauvegarde?->statut === 'reussie' ? 'Réussie' : 'Non disponible' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4 mb-lg-5" aria-labelledby="academique-titre">
        <div class="mb-3">
            <h2 class="h5 fw-bold mb-1" id="academique-titre">Gestion académique</h2>
            <p class="text-secondary small mb-0">Accédez rapidement aux principaux modules scolaires.</p>
        </div>
        <div class="row g-3">
            @foreach ($modulesAcademiques as $module)
                <div class="col-md-6 col-xl-4">
                    <a class="card border-0 shadow-sm module-card text-body text-decoration-none" href="{{ route($module['route']) }}">
                        <div class="card-body d-flex align-items-center gap-3 p-3 p-lg-4">
                            <span class="module-icon" style="--icon-color: var(--bs-{{ $module['couleur'] }});">
                                {{ $module['initiales'] }}
                            </span>
                            <span class="flex-grow-1">
                                <span class="d-block fw-semibold mb-1">{{ $module['titre'] }}</span>
                                <span class="d-block small text-secondary">{{ $module['description'] }}</span>
                            </span>
                            <span class="module-arrow" aria-hidden="true">›</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="gestion-titre">
        <div class="mb-3">
            <h2 class="h5 fw-bold mb-1" id="gestion-titre">Outils et rapports</h2>
            <p class="text-secondary small mb-0">Configuration scolaire, listes et consultation des rapports.</p>
        </div>
        <div class="row g-3">
            @foreach ($modulesGestion as $module)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a class="card border-0 shadow-sm management-card text-body text-decoration-none" href="{{ route($module['route']) }}">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <span class="management-initials">{{ $module['initiales'] }}</span>
                            <span class="flex-grow-1 fw-semibold small">{{ $module['titre'] }}</span>
                            <span class="text-secondary" aria-hidden="true">→</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

</main>
@endsection
