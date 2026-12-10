@extends('layouts.app')

@section('title')
Espace secrétaire - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace secrétaire</p>
        <h1 class="h2 mb-2">Gestion administrative et scolaire</h1>
        <p class="text-secondary mb-0">
            Année active : {{ $anneeActive?->nom ?? 'Aucune année scolaire active' }}
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Élèves enregistrés</div>
                    <div class="fs-2 fw-bold">{{ number_format($eleves, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Élèves actifs</div>
                    <div class="fs-2 fw-bold">{{ number_format($elevesActifs, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Nouvelles inscriptions</div>
                    <div class="fs-2 fw-bold">{{ number_format($nouveauxInscrits, 0, ',', ' ') }}</div>
                    <div class="small text-secondary">Derniers 30 jours</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Réinscriptions</div>
                    <div class="fs-2 fw-bold">{{ number_format($reinscriptions, 0, ',', ' ') }}</div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($alertes as $alerte)
        <div class="alert alert-{{ $alerte['niveau'] }}" role="alert">{{ $alerte['message'] }}</div>
    @endforeach

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="effectifs-classe">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="effectifs-classe">Effectifs par classe</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Classe</th>
                                    <th scope="col">Niveau</th>
                                    <th scope="col">Option</th>
                                    <th scope="col" class="text-end">Effectif</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($effectifsParClasse as $classe)
                                    <tr>
                                        <th scope="row">{{ $classe->nom }}</th>
                                        <td>{{ $classe->niveau?->nom ?? '—' }}</td>
                                        <td>{{ $classe->option?->nom ?? '—' }}</td>
                                        <td class="text-end">{{ $classe->inscriptions_actives_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center text-secondary py-4" colspan="4">Aucune classe disponible.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="inscriptions-recentes">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="inscriptions-recentes">Inscriptions récentes</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($inscriptionsRecentes as $inscription)
                        <a
                            class="list-group-item list-group-item-action"
                            href="{{ route('inscriptions.show', $inscription) }}"
                        >
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <strong>{{ trim($inscription->eleve->nom.' '.$inscription->eleve->postnom.' '.$inscription->eleve->prenom) }}</strong>
                                    <div class="small text-secondary">{{ $inscription->classe->nom }}</div>
                                </div>
                                <small class="text-secondary text-nowrap">
                                    {{ $inscription->date_inscription->format('d/m/Y') }}
                                </small>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-secondary py-4">Aucune inscription récente.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <a class="btn btn-primary" href="{{ route('inscriptions.index') }}">Gérer les inscriptions</a>
        <a class="btn btn-outline-primary" href="{{ route('eleves.index') }}">Gérer les élèves</a>
        <a class="btn btn-outline-primary" href="{{ route('classes.index') }}">Gérer les classes</a>
        <a class="btn btn-outline-primary" href="{{ route('bulletins.index') }}">Consulter les bulletins</a>
    </div>
</div>
@endsection
