@extends('layouts.app')

@section('title')
Années scolaires - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
            <h1 class="h2 mb-0">Gestion des années scolaires</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('annees_scolaires.create') }}">Ajouter une année scolaire</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <section class="card border-0 shadow-sm" aria-labelledby="liste-annees">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-annees">Années enregistrées</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Année scolaire</th>
                            <th scope="col">Date de début</th>
                            <th scope="col">Date de fin</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($annees as $annee)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <th scope="row">{{ $annee->nom }}</th>
                                <td>{{ $annee->date_debut->format('d/m/Y') }}</td>
                                <td>{{ $annee->date_fin->format('d/m/Y') }}</td>
                                <td>
                                    @if ($annee->statut)
                                        <span class="badge text-bg-success">Active</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('annees_scolaires.show', $annee->id) }}">Voir</a>
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('annees_scolaires.edit', $annee->id) }}">Modifier</a>

                                        @if (! $annee->statut)
                                            <form action="{{ route('annees_scolaires.activer', $annee->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-success" type="submit">Activer</button>
                                            </form>
                                        @else
                                            <span class="badge text-bg-light border text-secondary align-self-center">Année en cours</span>
                                        @endif

                                        <form
                                            action="{{ route('annees_scolaires.destroy', $annee->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette année scolaire ?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="6">Aucune année scolaire enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
