@extends('layouts.app')

@section('title')
Tarifs des frais scolaires - Institut JIKAZE
@endsection

@push('page-styles')
    <link href="{{ asset('css/accounting.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 accounting-page-header accounting-actions">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Finances</p>
            <h1 class="h2 mb-0">Tarifs des frais scolaires</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('tarifs_frais_scolaires.create') }}">Ajouter un tarif</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <section class="card accounting-panel accounting-table-card">
        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
            <h2 class="h5 mb-0">Liste des tarifs</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Type de frais</th>
                        <th>Degré / Niveau</th>
                        <th>Année scolaire</th>
                        <th>Montant</th>
                        <th>Périodicité</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tarifs as $tarif)
                        <tr>
                            <td>{{ $loop->iteration + ($tarifs->currentPage() - 1) * $tarifs->perPage() }}</td>
                            <td>{{ $tarif->typeFraisScolaire->nom }}</td>
                            <td>{{ $tarif->niveau->nom }}</td>
                            <td>{{ $tarif->anneeScolaire->nom }}</td>
                            <td class="text-nowrap fw-semibold">
                                {{ number_format((float) $tarif->montant, 2, ',', ' ') }} {{ $tarif->devise }}
                            </td>
                            <td>{{ ucfirst($tarif->periodicite) }}</td>
                            <td>
                                <span class="badge {{ $tarif->statut ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $tarif->statut ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end flex-wrap gap-1">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('tarifs_frais_scolaires.show', $tarif->id) }}">Voir</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('tarifs_frais_scolaires.edit', $tarif->id) }}">Modifier</a>
                                    <form action="{{ route('tarifs_frais_scolaires.destroy', $tarif->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce tarif ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Aucun tarif scolaire enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $tarifs->links() }}</div>
    </section>
</div>
@endsection
