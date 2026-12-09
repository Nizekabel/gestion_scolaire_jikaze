<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listes de classe - Institut JIKAZE</title>

    <style>
        @media print {
            .actions, form {
                display: none;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>

    <h1>INSTITUT JIKAZE</h1>
    <h2>Listes des élèves par classe</h2>

    <p class="actions">
        <a href="{{ route('inscriptions.index') }}">
            Retour aux inscriptions
        </a>
    </p>

    <hr>

    <h3>Filtrer la liste</h3>

    @php
        // Adapter les classes parallèles au degré sélectionné
        $classesParalleles = $niveauId
            ? $classes->where('niveau_id', $niveauId)
                ->pluck('nom')->unique()->sort()->values()
            : $classes->pluck('nom')
                ->unique()->sort()->values();
    @endphp

    <form method="GET" action="{{ route('listes_classes.index') }}">

        <label>Année scolaire :</label>
        <select name="annee_scolaire_id">
            <option value="">Toutes les années</option>

            @foreach($anneesScolaires as $annee)
                <option value="{{ $annee->id }}"
                    {{ (string)$anneeScolaireId === (string)$annee->id ? 'selected' : '' }}>
                    {{ $annee->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Degré (niveau) :</label>
        <select name="niveau_id">
            <option value="">Tous les degrés</option>

            @foreach($niveaux as $niveau)
                <option value="{{ $niveau->id }}"
                    {{ (string)$niveauId === (string)$niveau->id ? 'selected' : '' }}>
                    {{ $niveau->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Option :</label>
        <select name="option_id">
            <option value="">Toutes les options</option>

            @foreach($options as $option)
                <option value="{{ $option->id }}"
                    {{ (string)$optionId === (string)$option->id ? 'selected' : '' }}>
                    {{ $option->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Classe parallèle :</label>
        <select name="parallele">
            <option value="">Toutes les classes parallèles</option>

            @foreach($classesParalleles as $nomParallele)
                <option value="{{ $nomParallele }}"
                    {{ $parallele === $nomParallele ? 'selected' : '' }}>
                    {{ $nomParallele }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Classe complète :</label>
        <select name="classe_id">
            <option value="">Toutes les classes</option>

            @foreach($classes as $classe)
                <option value="{{ $classe->id }}"
                    {{ (string)$classeId === (string)$classe->id ? 'selected' : '' }}>
                    {{ $classe->niveau->nom }}
                    -
                    {{ $classe->option->nom ?? 'Sans option' }}
                    -
                    {{ $classe->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Afficher</button>
        <a href="{{ route('listes_classes.index') }}">Réinitialiser</a>

    </form>

    <hr>

    <h3>Résultat</h3>

    <p>
        <strong>Nombre d'élèves :</strong>
        {{ $inscriptions->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Postnom</th>
                <th>Prénom</th>
                <th>Classe</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inscriptions as $index => $inscription)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $inscription->eleve->matricule }}</td>
                    <td>{{ $inscription->eleve->nom }}</td>
                    <td>{{ $inscription->eleve->postnom }}</td>
                    <td>{{ $inscription->eleve->prenom }}</td>
                    <td>
                        {{ $inscription->classe->niveau->nom }}
                        -
                        {{ $inscription->classe->option->nom ?? 'Sans option' }}
                        -
                        {{ $inscription->classe->nom }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Aucun élève inscrit pour les critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <button class="actions" onclick="window.print()">
        Imprimer la liste
    </button>

</body>
</html>
