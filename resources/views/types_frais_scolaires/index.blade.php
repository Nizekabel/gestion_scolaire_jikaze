@extends('layouts.app')

@section('title')
Types de frais scolaires - Institut JIKAZE
@endsection

@push('page-styles')
    <link href="{{ asset('css/accounting.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 accounting-page-header accounting-actions">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Finances</p>
            <h1 class="h2 mb-0">Types de frais scolaires</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('types_frais_scolaires.create') }}">Ajouter un type de frais</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="card accounting-panel accounting-table-card">
        <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom du frais</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($typesFrais as $typeFrais)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $typeFrais->nom }}</td>
                    <td>{{ $typeFrais->description ?? 'Aucune description' }}</td>
                    <td>
                        {{ $typeFrais->statut ? 'Actif' : 'Inactif' }}
                    </td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('types_frais_scolaires.show', $typeFrais) }}">
                            Voir
                        </a>

                        |

                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('types_frais_scolaires.edit', $typeFrais) }}">
                            Modifier
                        </a>

                        |

                        <form class="d-inline" action="{{ route('types_frais_scolaires.destroy', $typeFrais) }}"
                              method="POST"
                              >
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger" type="submit"
                                    onclick="return confirm('Voulez-vous vraiment supprimer ce type de frais ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Aucun type de frais scolaire enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
        </div>
    </div>

    <div>
        {{ $typesFrais->links() }}
    </div>
</div>
@endsection
