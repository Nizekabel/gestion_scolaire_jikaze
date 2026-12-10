@extends('layouts.app')

@section('title')
Types de frais scolaires - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Gestion des types de frais scolaires</h2>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <p>
        <a class="btn btn-primary mb-3" href="{{ route('types_frais_scolaires.create') }}">
            Ajouter un type de frais
        </a>
    </p>

    <div class="card border-0 shadow-sm">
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
@endsection
