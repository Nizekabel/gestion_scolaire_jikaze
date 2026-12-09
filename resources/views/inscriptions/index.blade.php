<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscriptions - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Gestion des inscriptions annuelles</h2>

    <a href="{{ route('inscriptions.create') }}">
        Nouvelle inscription
    </a>

    <hr>

    <h3>Rechercher et filtrer les inscriptions</h3>

    {{-- Afficher les erreurs de validation --}}
    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('inscriptions.index') }}" method="GET">

        <p>
            <label for="recherche">Rechercher un élève :</label><br>
            <input
                type="text"
                id="recherche"
                name="recherche"
                value="{{ request('recherche') }}"
                placeholder="Matricule, nom, postnom ou prénom"
            >
        </p>

        <p>
            <label for="annee_scolaire_id">Année scolaire :</label><br>
            <select name="annee_scolaire_id" id="annee_scolaire_id">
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
            <select name="classe_id" id="classe_id">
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
            <select name="statut" id="statut">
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
                type="date"
                id="date_debut"
                name="date_debut"
                value="{{ request('date_debut') }}"
            >
        </p>

        <p>
            <label for="date_fin">Date d'inscription jusqu'au :</label><br>
            <input
                type="date"
                id="date_fin"
                name="date_fin"
                value="{{ request('date_fin') }}"
            >
        </p>

        <button type="submit">
            Appliquer les filtres
        </button>

        <a href="{{ route('inscriptions.index') }}">
            Réinitialiser
        </a>

    </form>

    <hr>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if(session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <h3>Liste des inscriptions</h3>

    <table border="1" cellpadding="10" cellspacing="0">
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
                            <strong style="color: green;">
                                Active
                            </strong>
                        @else
                            <strong style="color: red;">
                                Annulée
                            </strong>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('inscriptions.show', $inscription->id) }}">
                            Voir
                        </a>

                        @if($inscription->statut === 'active')
                            |

                            <a href="{{ route('inscriptions.edit', $inscription->id) }}">
                                Modifier
                            </a>

                            |

                            <form
                                action="{{ route('inscriptions.destroy', $inscription->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Voulez-vous vraiment annuler cette inscription ?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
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

    <br>

    {{ $inscriptions->links() }}

</body>
</html>
