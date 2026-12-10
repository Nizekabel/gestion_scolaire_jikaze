@extends('layouts.app')

@section('title')
Mon espace - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace élève</p>
        <h1 class="h2 mb-2">Bienvenue, {{ $eleve->prenom }}</h1>
        <p class="text-secondary mb-0">Consultez vos informations scolaires et vos résultats.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <section class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0">Mes informations scolaires</h2>
        </div>
        <div class="card-body p-4">
            <dl class="row mb-0">
                <dt class="col-sm-4">Matricule</dt>
                <dd class="col-sm-8">{{ $eleve->matricule }}</dd>
                <dt class="col-sm-4">Nom complet</dt>
                <dd class="col-sm-8">{{ trim($eleve->nom.' '.$eleve->postnom.' '.$eleve->prenom) }}</dd>
                <dt class="col-sm-4">Année scolaire</dt>
                <dd class="col-sm-8">{{ $inscription?->anneeScolaire->nom ?? 'Aucune année active' }}</dd>
                <dt class="col-sm-4">Classe</dt>
                <dd class="col-sm-8">{{ $classeCourante?->nom ?? 'Aucune classe enregistrée' }}</dd>
                <dt class="col-sm-4">Option</dt>
                <dd class="col-sm-8">{{ $classeCourante?->option?->nom ?? 'Aucune option' }}</dd>
                <dt class="col-sm-4">Sexe</dt>
                <dd class="col-sm-8">
                    @if ($eleve->sexe === 'F')
                        Féminin
                    @elseif ($eleve->sexe === 'M')
                        Masculin
                    @else
                        Non renseigné
                    @endif
                </dd>
                <dt class="col-sm-4">Date de naissance</dt>
                <dd class="col-sm-8">{{ $eleve->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}</dd>
                <dt class="col-sm-4">Lieu de naissance</dt>
                <dd class="col-sm-8">{{ $eleve->lieu_naissance ?: 'Non renseigné' }}</dd>
            </dl>
        </div>
    </section>

    @if (! $hasActiveInscription)
        <div class="alert alert-warning" role="alert">
            Aucun dossier d’inscription actif n’est disponible pour cette année scolaire.
        </div>
    @endif

    @if ($bulletin)
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary">Pourcentage scolaire</div>
                        <div class="fs-2 fw-bold">
                            {{ $bulletin['bulletin']['pourcentageAnnuel'] === null
                                ? '—'
                                : number_format($bulletin['bulletin']['pourcentageAnnuel'], 2, ',', ' ').' %' }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary">Place dans la classe</div>
                        <div class="fs-2 fw-bold">
                            {{ $bulletin['bulletin']['rang'] === null
                                ? '—'
                                : $bulletin['bulletin']['rang'].' / '.$bulletin['effectif'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-7">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="derniers-resultats">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="derniers-resultats">Derniers résultats</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Matière</th>
                                    <th scope="col">Période</th>
                                    <th scope="col">Évaluation</th>
                                    <th scope="col">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($derniersResultats as $resultat)
                                    <tr>
                                        <th scope="row">{{ $resultat->evaluation->matiere->nom }}</th>
                                        <td>{{ $resultat->evaluation->periodeScolaire->nom }}</td>
                                        <td>{{ $resultat->evaluation->titre }}</td>
                                        <td>{{ number_format((float) $resultat->note, 2, ',', ' ') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center text-secondary py-4" colspan="4">Aucun résultat disponible.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="notifications-eleve">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="notifications-eleve">Notifications personnelles</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($notifications as $notification)
                        <div class="list-group-item">
                            <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                            <div class="small text-secondary">{{ $notification->data['message'] ?? '' }}</div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-secondary py-4">Aucune notification.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('eleve.notes') }}">Voir mes notes</a>
        <a class="btn btn-outline-primary" href="{{ route('eleve.bulletin') }}">Voir mon bulletin</a>
        <a class="btn btn-outline-secondary" href="{{ route('eleve.profile') }}">Voir mon profil</a>
    </div>
</div>
@endsection
