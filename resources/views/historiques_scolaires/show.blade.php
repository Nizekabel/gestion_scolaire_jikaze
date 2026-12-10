@extends('layouts.app')

@section('title')
Historique scolaire - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Élèves</p>
            <h1 class="h2 mb-2">Historique scolaire</h1>
            <p class="text-secondary mb-0">{{ $eleve->nom }} {{ $eleve->postnom }} {{ $eleve->prenom }}</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('eleves.show', $eleve->id) }}">Retour au dossier de l'élève</a>
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="identite-eleve">
        <div class="card-header border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="identite-eleve">Informations de l'élève</h2>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Matricule</dt><dd class="col-sm-9">{{ $eleve->matricule }}</dd>
                <dt class="col-sm-3">Nom</dt><dd class="col-sm-9">{{ $eleve->nom }}</dd>
                <dt class="col-sm-3">Postnom</dt><dd class="col-sm-9">{{ $eleve->postnom ?? '-' }}</dd>
                <dt class="col-sm-3">Prénom</dt><dd class="col-sm-9">{{ $eleve->prenom }}</dd>
            </dl>
        </div>
    </section>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="parcours-scolaire">
        <div class="card-header border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="parcours-scolaire">Parcours scolaire</h2>
        </div>
        <div class="card-body p-0">
            @if ($inscriptions->isEmpty())
                <p class="alert alert-info m-4 mb-0" role="status">Aucune inscription scolaire enregistrée pour cet élève.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Année scolaire</th>
                                <th scope="col">Niveau</th>
                                <th scope="col">Option</th>
                                <th scope="col">Classe</th>
                                <th scope="col">Date d'inscription</th>
                                <th scope="col">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inscriptions as $inscription)
                                <tr>
                                    <td>{{ $inscription->anneeScolaire->nom }}</td>
                                    <td>{{ $inscription->classe->niveau->nom }}</td>
                                    <td>{{ $inscription->classe->option->nom ?? '-' }}</td>
                                    <td>{{ $inscription->classe->nom }}</td>
                                    <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                                    <td>{{ $inscription->statut }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="changements-classe">
        <div class="card-header border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="changements-classe">Historique des changements de classe</h2>
        </div>
        <div class="card-body p-0">
            @if ($changements->isEmpty())
                <p class="alert alert-info m-4 mb-0" role="status">Aucun changement de classe enregistré pour cet élève.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Année scolaire</th>
                                <th scope="col">Ancienne classe</th>
                                <th scope="col">Nouvelle classe</th>
                                <th scope="col">Date du changement</th>
                                <th scope="col">Motif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($changements as $changement)
                                <tr>
                                    <td>{{ $changement->anneeScolaire->nom }}</td>
                                    <td>
                                        {{ $changement->ancienneClasse->niveau->nom }}
                                        {{ $changement->ancienneClasse->option->nom ?? '' }}
                                        {{ $changement->ancienneClasse->nom }}
                                    </td>
                                    <td>
                                        {{ $changement->nouvelleClasse->niveau->nom }}
                                        {{ $changement->nouvelleClasse->option->nom ?? '' }}
                                        {{ $changement->nouvelleClasse->nom }}
                                    </td>
                                    <td>{{ $changement->date_changement->format('d/m/Y') }}</td>
                                    <td>{{ $changement->motif ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
