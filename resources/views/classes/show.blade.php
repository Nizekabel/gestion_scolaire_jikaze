@extends('layouts.app')

@section('title')
Détails de la classe - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
            <h1 class="h2 mb-2">Détails de la classe</h1>
            <p class="text-secondary mb-0">{{ $classe->nom }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('classes.index') }}">Retour à la liste</a>
            <a class="btn btn-primary" href="{{ route('classes.edit', $classe) }}">Modifier cette classe</a>
        </div>
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="informations-classe">
        <div class="card-header border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="informations-classe">Informations générales</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <tbody>
                        <tr><th scope="row">Nom de la classe</th><td>{{ $classe->nom }}</td></tr>
                        <tr><th scope="row">Niveau</th><td>{{ $classe->niveau->nom ?? 'Non défini' }}</td></tr>
                        <tr><th scope="row">Option</th><td>{{ $classe->option->nom ?? 'Aucune option' }}</td></tr>
                        <tr><th scope="row">Description</th><td>{{ $classe->description ?? 'Aucune description' }}</td></tr>
                        <tr>
                            <th scope="row">Statut</th>
                            <td>
                                <span class="badge {{ $classe->statut ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $classe->statut ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        <tr><th scope="row">Nombre d'inscriptions</th><td>{{ $classe->inscriptions->count() }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="inscriptions-classe">
        <div class="card-header border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="inscriptions-classe">Inscriptions associées à cette classe</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Matricule</th>
                            <th scope="col">Nom de l'élève</th>
                            <th scope="col">Postnom</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Année scolaire</th>
                            <th scope="col">Statut de l'inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classe->inscriptions as $inscription)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $inscription->eleve->matricule ?? 'Non renseigné' }}</td>
                                <td>{{ $inscription->eleve->nom ?? 'Non renseigné' }}</td>
                                <td>{{ $inscription->eleve->postnom ?? 'Non renseigné' }}</td>
                                <td>{{ $inscription->eleve->prenom ?? 'Non renseigné' }}</td>
                                <td>{{ $inscription->anneeScolaire->nom ?? 'Non renseignée' }}</td>
                                <td>{{ $inscription->statut ?? 'Non renseigné' }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-secondary py-4" colspan="7">Aucune inscription associée à cette classe.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
