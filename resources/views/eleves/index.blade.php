<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des élèves - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Gestion des élèves</h2>

    <h3>Liste des élèves</h3>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('eleves.create') }}">
        <button type="button">+ Inscrire un nouvel élève</button>
    </a>

    <br><br>

    <form action="{{ route('eleves.index') }}" method="GET">

        <label for="recherche">Rechercher un élève :</label>

        <input
            type="text"
            name="recherche"
            id="recherche"
            value="{{ $recherche }}"
            placeholder="Matricule, nom, postnom ou prénom"
        >

        <br><br>

        <label for="statut">Statut :</label>

        <select name="statut" id="statut">
            <option value="">Tous les élèves</option>

            <option value="1" {{ $statut === '1' ? 'selected' : '' }}>
                Actifs
            </option>

            <option value="0" {{ $statut === '0' ? 'selected' : '' }}>
                Inactifs
            </option>
        </select>

        <br><br>

        <label for="classe_id">Classe :</label>

        <select name="classe_id" id="classe_id">
            <option value="">Toutes les classes</option>

            @foreach($classes as $classe)
                <option value="{{ $classe->id }}"
                    {{ (string) $classeId === (string) $classe->id ? 'selected' : '' }}>

                    {{ $classe->niveau->nom }}

                    @if($classe->option)
                        - {{ $classe->option->nom }}
                    @endif

                    - {{ $classe->nom }}

                </option>
            @endforeach
        </select>

        <br><br>

        <label for="option_id">Option :</label>

        <select name="option_id" id="option_id">
            <option value="">Toutes les options</option>

            @foreach($options as $option)
                <option value="{{ $option->id }}"
                    {{ (string) $optionId === (string) $option->id ? 'selected' : '' }}>

                    {{ $option->nom }}

                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Appliquer les filtres</button>

        <a href="{{ route('eleves.index') }}">Réinitialiser</a>

    </form>

    <br>

    @if($eleves->count() > 0)

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Postnom</th>
                    <th>Prénom</th>
                    <th>Sexe</th>
                    <th>Classe</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>
                @foreach($eleves as $eleve)
                    <tr>
                        <td>{{ $eleve->matricule }}</td>

                        <td>
                            <a href="{{ route('eleves.show', $eleve->id) }}">
                                {{ $eleve->nom }}
                            </a>
                        </td>

                        <td>{{ $eleve->postnom }}</td>
                        <td>{{ $eleve->prenom }}</td>
                        <td>{{ $eleve->sexe }}</td>
                        <td>{{ $eleve->classe->nom }}</td>

                        <td>
                            {{ $eleve->statut ? 'Actif' : 'Inactif' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $eleves->links() }}

    @else

        <p>Aucun élève trouvé.</p>

    @endif

</body>
</html>