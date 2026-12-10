@extends('layouts.app')

@section('title')
Inscriptions - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Gestion des inscriptions annuelles</h2>

    <a class="btn btn-primary mb-3" href="{{ route('inscriptions.create') }}">
        Nouvelle inscription
    </a>

    <hr>

    <h3>Rechercher et filtrer les inscriptions</h3>

    {{-- Afficher les erreurs de validation --}}
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('inscriptions.index') }}" method="GET" class="card card-body shadow-sm mb-4">

        <p>
            <label for="recherche">Rechercher un élève :</label><br>
            <input
                class="form-control"
                type="text"
                id="recherche"
                name="recherche"
                value="{{ request('recherche') }}"
                placeholder="Matricule, nom, postnom ou prénom"
            >
        </p>

        <p>
            <label for="annee_scolaire_id">Année scolaire :</label><br>
            <select class="form-select" name="annee_scolaire_id" id="annee_scolaire_id">
                <option value="">Toutes les années</option>

                @foreach($annees as $annee)
                    <option
                        value="{{ $annee->id }}"
                        {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}
                    >
                        {{ $annee->nom }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="classe_id">Classe :</label><br>
            <select class="form-select" name="classe_id" id="classe_id">
                <option value="">Toutes les classes</option>

                @foreach($classes as $classe)
                    <option
                        value="{{ $classe->id }}"
                        {{ request('classe_id') == $classe->id ? 'selected' : '' }}
                    >
                        {{ $classe->niveau->nom }}

                        @if($classe->option)
                            - {{ $classe->option->nom }}
                        @endif

                        - {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="statut">Statut :</label><br>
            <select class="form-select" name="statut" id="statut">
                <option value="">Tous les statuts</option>

                <option
                    value="active"
                    {{ request('statut') === 'active' ? 'selected' : '' }}
                >
                    Active
                </option>

                <option
                    value="annulee"
                    {{ request('statut') === 'annulee' ? 'selected' : '' }}
                >
                    Annulée
                </option>
            </select>
        </p>

        <p>
            <label for="date_debut">Date d'inscription à partir du :</label><br>
            <input
                class="form-control"
                type="date"
                id="date_debut"
                name="date_debut"
                value="{{ request('date_debut') }}"
            >
        </p>

        <p>
            <label for="date_fin">Date d'inscription jusqu'au :</label><br>
            <input
                class="form-control"
                type="date"
                id="date_fin"
                name="date_fin"
                value="{{ request('date_fin') }}"
            >
        </p>

        <button class="btn btn-primary" type="submit">
            Appliquer les filtres
        </button>

        <a class="btn btn-outline-secondary" href="{{ route('inscriptions.index') }}">
            Réinitialiser
        </a>

    </form>

    <hr>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <h3>Liste des inscriptions</h3>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Matricule</th>
                <th>Nom de l'élève</th>
                <th>Année scolaire</th>
                <th>Niveau</th>
                <th>Classe</th>
                <th>Date d'inscription</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inscriptions as $inscription)
                <tr>
                    <td>{{ $inscriptions->firstItem() + $loop->index }}</td>

                    <td>{{ $inscription->eleve->matricule }}</td>

                    <td>
                        {{ $inscription->eleve->nom }}
                        {{ $inscription->eleve->postnom }}
                        {{ $inscription->eleve->prenom }}
                    </td>

                    <td>{{ $inscription->anneeScolaire->nom }}</td>

                    <td>{{ $inscription->classe->niveau->nom }}</td>

                    <td>
                        @if($inscription->classe->option)
                            {{ $inscription->classe->option->nom }} -
                        @endif
                        {{ $inscription->classe->nom }}
                    </td>

                    <td>
                        {{ $inscription->date_inscription->format('d/m/Y') }}
                    </td>

                    <td>
                        @if($inscription->statut === 'active')
                            <span class="badge text-bg-success">
                                Active
                            </span>
                        @else
                            <span class="badge text-bg-danger">
                                Annulée
                            </span>
                        @endif
                    </td>

                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('inscriptions.show', $inscription->id) }}">
                            Voir
                        </a>

                        @if($inscription->statut === 'active')
                            |

                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('inscriptions.edit', $inscription->id) }}">
                                Modifier
                            </a>

                            |

                            <form
                                action="{{ route('inscriptions.destroy', $inscription->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Voulez-vous vraiment annuler cette inscription ?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                    Annuler
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9">
                        Aucune inscription ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
        </div>
    </div>

    <br>

    {{ $inscriptions->links() }}
@endsection
