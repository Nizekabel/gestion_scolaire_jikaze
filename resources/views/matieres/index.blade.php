<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des matières - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .conteneur {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .entete {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .bouton {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .ajouter {
            background: #2563eb;
        }

        .voir {
            background: #0f766e;
        }

        .modifier {
            background: #d97706;
        }

        .desactiver {
            background: #dc2626;
        }

        .filtres {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input, select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #dcfce7;
            color: #166534;
        }

        .erreurs {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f7;
        }

        .actif {
            color: #166534;
            background: #dcfce7;
            padding: 5px 9px;
            border-radius: 15px;
        }

        .inactif {
            color: #991b1b;
            background: #fee2e2;
            padding: 5px 9px;
            border-radius: 15px;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
        }

        @media (max-width: 700px) {
            body {
                padding: 10px;
            }

            .conteneur {
                padding: 15px;
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>
</head>

<body>

<div class="conteneur">

    <div class="entete">
        <div>
            <h1>Gestion des matières</h1>
            <p>INSTITUT JIKAZE – Kiwanja, Nord-Kivu</p>
        </div>

        <a href="{{ route('matieres.create') }}" class="bouton ajouter">
            + Ajouter une matière
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Messages d'erreur --}}
    @if($errors->any())
        <div class="erreurs">
            <strong>Une erreur est survenue :</strong>
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Recherche et filtre --}}
    <form action="{{ route('matieres.index') }}" method="GET" class="filtres">

        <input
            type="text"
            name="recherche"
            placeholder="Rechercher par code ou nom..."
            value="{{ request('recherche') }}"
        >

        <select name="statut">
            <option value="">Tous les statuts</option>
            <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>
                Actives
            </option>
            <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>
                Inactives
            </option>
        </select>

        <button type="submit" class="bouton voir">
            Rechercher
        </button>

        <a href="{{ route('matieres.index') }}" class="bouton desactiver">
            Réinitialiser
        </a>

    </form>

    {{-- Tableau des matières --}}
    <table>

        <thead>
            <tr>
                <th>N°</th>
                <th>Code</th>
                <th>Nom de la matière</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($matieres as $matiere)

                <tr>
                    <td>{{ $loop->iteration + ($matieres->currentPage() - 1) * $matieres->perPage() }}</td>

                    <td>{{ $matiere->code }}</td>

                    <td>{{ $matiere->nom }}</td>

                    <td>{{ $matiere->description ?: '-' }}</td>

                    <td>
                        @if($matiere->statut)
                            <span class="actif">Active</span>
                        @else
                            <span class="inactif">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <div class="actions">

                            <a href="{{ route('matieres.show', $matiere->id) }}"
                               class="bouton voir">
                                Voir
                            </a>

                            <a href="{{ route('matieres.edit', $matiere->id) }}"
                               class="bouton modifier">
                                Modifier
                            </a>

                            @if($matiere->statut)
                                <form action="{{ route('matieres.destroy', $matiere->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Voulez-vous vraiment désactiver cette matière ?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="bouton desactiver">
                                        Désactiver
                                    </button>

                                </form>
                            @endif

                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" style="text-align:center;">
                        Aucune matière enregistrée pour le moment.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Pagination --}}
    <div class="pagination">
        {{ $matieres->links() }}
    </div>

</div>

</body>
</html>
