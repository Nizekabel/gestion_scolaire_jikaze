@extends('layouts.app')

@section('title')
Espace préfet des études - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace préfet des études</p>
        <h1 class="h2 mb-2">Supervision pédagogique</h1>
        <p class="text-secondary mb-0">
            Année active : {{ $anneeActive?->nom ?? 'Aucune année scolaire active' }}
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Élèves inscrits</div>
                    <div class="fs-2 fw-bold">{{ number_format($elevesInscrits, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Classes actives</div>
                    <div class="fs-2 fw-bold">{{ number_format($classes, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Enseignants actifs</div>
                    <div class="fs-2 fw-bold">{{ number_format($enseignants, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Progression des notes</div>
                    <div class="fs-2 fw-bold">{{ number_format($progressionNotes, 1, ',', ' ') }} %</div>
                    <div class="small text-secondary">{{ $saisis }} / {{ $attendus }} notes</div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($alertes as $alerte)
        <div class="alert alert-{{ $alerte['niveau'] }}" role="alert">{{ $alerte['message'] }}</div>
    @endforeach

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="etat-resultats">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="etat-resultats">État des résultats</h2>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-7">Évaluations en attente</dt>
                        <dd class="col-5 text-end">{{ $evaluationsEnAttente }}</dd>
                        <dt class="col-7">Bulletins disponibles</dt>
                        <dd class="col-5 text-end">{{ $bulletinsDisponibles }}</dd>
                        <dt class="col-7">Résultats définitifs</dt>
                        <dd class="col-5 text-end">{{ $resultatsDefinitifs }}</dd>
                        <dt class="col-7">Résultats provisoires</dt>
                        <dd class="col-5 text-end">{{ $resultatsProvisoires }}</dd>
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-6">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="effectifs-prefet">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="effectifs-prefet">Effectifs par classe</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Classe</th>
                                    <th scope="col">Niveau</th>
                                    <th scope="col" class="text-end">Effectif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($effectifsParClasse as $classe)
                                    <tr>
                                        <th scope="row">{{ $classe->nom }}</th>
                                        <td>{{ $classe->niveau?->nom ?? '—' }}</td>
                                        <td class="text-end">{{ $classe->inscriptions_actives_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center text-secondary py-4" colspan="3">Aucune classe active.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('cahiers_cotes.index') }}">Contrôler les cahiers</a>
        <a class="btn btn-outline-primary" href="{{ route('evaluations.index') }}">Consulter les évaluations</a>
        <a class="btn btn-outline-primary" href="{{ route('bulletins.index') }}">Contrôler les bulletins</a>
        <a class="btn btn-outline-primary" href="{{ route('statistiques.index') }}">Voir les statistiques</a>
    </div>
</div>
@endsection
