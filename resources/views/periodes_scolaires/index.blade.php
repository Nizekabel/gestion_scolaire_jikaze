<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Périodes scolaires - Institut JIKAZE</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary { background: #2563eb; }
        .btn-info { background: #0891b2; }
        .btn-warning { background: #d97706; }
        .btn-success { background: #15803d; }
        .btn-danger { background: #dc2626; }

        form.filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        select {
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f6;
        }

        .badge {
            padding: 5px 9px;
            border-radius: 12px;
            font-size: 12px;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions-cell {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .actions-cell form {
            display: inline;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 750px) {
            body { padding: 10px; }
            .container { padding: 15px; overflow-x: auto; }
            table { min-width: 850px; }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Gestion des périodes scolaires</h1>

    <p class="description">
        Liste des quatre périodes organisées en deux semestres pour chaque année scolaire.
    </p>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="actions">

        <a href="{{ route('periodes_scolaires.create') }}"
           class="btn btn-primary">
            Ajouter une période
        </a>

        <form method="GET"
              action="{{ route('periodes_scolaires.index') }}"
              class="filter">

            <select name="annee_scolaire_id">
                <option value="">Toutes les années scolaires</option>

                @foreach($annees as $annee)
                    <option value="{{ $annee->id }}"
                        {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                        {{ $annee->nom }}
                    </option>
                @endforeach
            </select>

            <select name="statut">
                <option value="">Tous les statuts</option>
                <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            <button type="submit" class="btn btn-info">
                Filtrer
            </button>

            <a href="{{ route('periodes_scolaires.index') }}"
               class="btn btn-warning">
                Réinitialiser
            </a>
        </form>

    </div>

    <table>
        <thead>
            <tr>
                <th>Année scolaire</th>
                <th>N° période</th>
                <th>Semestre</th>
                <th>Nom</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($periodes as $periode)
                <tr>
                    <td>{{ $periode->anneeScolaire->nom }}</td>
                    <td>{{ $periode->numero }}</td>
                    <td>{{ $periode->semestre }}</td>
                    <td>{{ $periode->nom }}</td>
                    <td>{{ $periode->date_debut->format('d/m/Y') }}</td>
                    <td>{{ $periode->date_fin->format('d/m/Y') }}</td>

                    <td>
                        @if($periode->statut)
                            <span class="badge active">Active</span>
                        @else
                            <span class="badge inactive">Inactive</span>
                        @endif
                    </td>

                    <td class="actions-cell">
                        <a href="{{ route('periodes_scolaires.show', $periode) }}"
                           class="btn btn-info">
                            Voir
                        </a>

                        <a href="{{ route('periodes_scolaires.edit', $periode) }}"
                           class="btn btn-warning">
                            Modifier
                        </a>

                        @if($periode->statut)
                            <form action="{{ route('periodes_scolaires.destroy', $periode) }}"
                                  method="POST"
                                  onsubmit="return confirm('Voulez-vous désactiver cette période ?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Désactiver
                                </button>
                            </form>
                        @else
                            <form action="{{ route('periodes_scolaires.activer', $periode) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-success">
                                    Réactiver
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Aucune période scolaire n'est encore enregistrée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $periodes->links() }}
    </div>

</div>

</body>
</html>
