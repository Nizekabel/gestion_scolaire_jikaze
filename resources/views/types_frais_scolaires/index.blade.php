<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Types de frais scolaires - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Gestion des types de frais scolaires</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <p>
        <a href="{{ route('types_frais_scolaires.create') }}">
            Ajouter un type de frais
        </a>
    </p>

    <table border="1" cellpadding="10" cellspacing="0">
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
                        <a href="{{ route('types_frais_scolaires.show', $typeFrais) }}">
                            Voir
                        </a>

                        |

                        <a href="{{ route('types_frais_scolaires.edit', $typeFrais) }}">
                            Modifier
                        </a>

                        |

                        <form action="{{ route('types_frais_scolaires.destroy', $typeFrais) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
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

    <div>
        {{ $typesFrais->links() }}
    </div>

</body>
</html>
