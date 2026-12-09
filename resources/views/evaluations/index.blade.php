<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des évaluations - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .conteneur {
            max-width: 1250px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            color: #243b53;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .actions {
            margin-bottom: 20px;
        }

        .bouton {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .bouton:hover {
            opacity: 0.9;
        }

        .bouton-secondaire {
            background: #64748b;
        }

        .bouton-danger {
            background: #dc2626;
        }

        .bouton-success {
            background: #16a34a;
        }

        .filtres {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
            align-items: end;
        }

        .champ {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        select {
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
            min-width: 170px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #eef2f7;
        }

        .actions-table {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .actions-table a,
        .actions-table button {
            padding: 6px 9px;
            font-size: 12px;
        }

        .statut-active {
            color: #15803d;
            font-weight: bold;
        }

        .statut-inactive {
            color: #dc2626;
            font-weight: bold;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .succes {
            background: #dcfce7;
            color: #166534;
        }

        .erreur {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #2563eb;
            margin-right: 4px;
        }

        @media (max-width: 900px) {
            .conteneur {
                overflow-x: auto;
            }

            table {
                min-width: 1000px;
            }
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>Gestion des évaluations</h1>

    <p class="description">
        Liste des évaluations organisées par période scolaire, classe et matière.
    </p>

    @if (session('success'))
        <div class="message succes">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="message erreur">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="actions">
        <a href="{{ route('evaluations.create') }}" class="bouton">
            Ajouter une évaluation
        </a>
    </div>

    <form method="GET" action="{{ route('evaluations.index') }}" class="filtres">

        <div class="champ">
            <label for="periode_scolaire_id">Période scolaire</label>
            <select name="periode_scolaire_id" id="periode_scolaire_id">
                <option value="">Toutes les périodes</option>

                @foreach ($periodes as $periode)
                    <option value="{{ $periode->id }}"
                        {{ request('periode_scolaire_id') == $periode->id ? 'selected' : '' }}>
                        {{ $periode->nom }} -
                        {{ $periode->anneeScolaire->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="classe_id">Classe</label>
            <select name="classe_id" id="classe_id">
                <option value="">Toutes les classes</option>

                @foreach ($classes as $classe)
                    <option value="{{ $classe->id }}"
                        {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="matiere_id">Matière</label>
            <select name="matiere_id" id="matiere_id">
                <option value="">Toutes les matières</option>

                @foreach ($matieres as $matiere)
                    <option value="{{ $matiere->id }}"
                        {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                        {{ $matiere->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="statut">Statut</label>
            <select name="statut" id="statut">
                <option value="">Tous les statuts</option>
                <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <button type="submit" class="bouton">Filtrer</button>

        <a href="{{ route('evaluations.index') }}" class="bouton bouton-secondaire">
            Réinitialiser
        </a>

    </form>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Type</th>
                <th>Période</th>
                <th>Classe</th>
                <th>Matière</th>
                <th>Date</th>
                <th>Barème</th>
                <th>Coefficient</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($evaluations as $evaluation)
                <tr>
                    <td>{{ $evaluation->titre }}</td>
                    <td>{{ $evaluation->type }}</td>
                    <td>
                        {{ $evaluation->periodeScolaire->nom }}
                        ({{ $evaluation->periodeScolaire->anneeScolaire->nom }})
                    </td>
                    <td>{{ $evaluation->classe->nom }}</td>
                    <td>{{ $evaluation->matiere->nom }}</td>
                    <td>{{ $evaluation->date_evaluation->format('d/m/Y') }}</td>
                    <td>{{ $evaluation->bareme }}</td>
                    <td>{{ $evaluation->coefficient }}</td>
                    <td>
                        @if ($evaluation->statut)
                            <span class="statut-active">Active</span>
                        @else
                            <span class="statut-inactive">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions-table">

                            <a href="{{ route('evaluations.show', $evaluation) }}"
                               class="bouton bouton-secondaire">
                                Voir
                            </a>

                            <a href="{{ route('evaluations.edit', $evaluation) }}"
                               class="bouton">
                                Modifier
                            </a>

                            @if ($evaluation->statut)
                                <form action="{{ route('evaluations.destroy', $evaluation) }}"
                                      method="POST"
                                      onsubmit="return confirm('Voulez-vous désactiver cette évaluation ?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="bouton bouton-danger">
                                        Désactiver
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('evaluations.activer', $evaluation) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="bouton bouton-success">
                                        Réactiver
                                    </button>
                                </form>
                            @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">
                        Aucune évaluation n'est encore enregistrée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $evaluations->links() }}
    </div>

</div>

</body>
</html>
