<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des classes - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Gestion des classes</h2>

    <p>Liste des classes enregistrées dans l'établissement.</p>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <p>
        <a href="{{ route('classes.create') }}">Ajouter une classe</a>
    </p>

    <h3>Recherche et filtres</h3>

    <form action="{{ route('classes.index') }}" method="GET">

        <label for="recherche">Nom de la classe :</label>
        <input
            type="text"
            name="recherche"
            id="recherche"
            value="{{ request('recherche') }}"
        >

        <label for="niveau_id">Niveau :</label>
        <select name="niveau_id" id="niveau_id">
            <option value="">Tous les niveaux</option>

            @foreach($niveaux as $niveau)
                <option
                    value="{{ $niveau->id }}"
                    {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}
                >
                    {{ $niveau->nom }}
                </option>
            @endforeach
        </select>

        <label for="statut">Statut :</label>
        <select name="statut" id="statut">
            <option value="">Tous</option>
            <option value="1" {{ request('statut') === '1' ? 'selected' : '' }}>
                Active
            </option>
            <option value="0" {{ request('statut') === '0' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        <button type="submit">Rechercher</button>

        <a href="{{ route('classes.index') }}">Réinitialiser</a>

    </form>

    <h3>Liste des classes ({{ $classes->total() }})</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom de la classe</th>
                <th>Niveau</th>
                <th>Option</th>
                <th>Inscriptions</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($classes as $classe)
                <tr>
                    <td>{{ $classes->firstItem() + $loop->index }}</td>

                    <td>{{ $classe->nom }}</td>

                    <td>{{ $classe->niveau->nom ?? 'Non défini' }}</td>

                    <td>{{ $classe->option->nom ?? 'Aucune option' }}</td>

                    <td>{{ $classe->inscriptions_count }}</td>

                    <td>
                        {{ $classe->statut ? 'Active' : 'Inactive' }}
                    </td>

                    <td>
                        <a href="{{ route('classes.show', $classe) }}">
                            Voir
                        </a>

                        |

                        <a href="{{ route('classes.edit', $classe) }}">
                            Modifier
                        </a>

                        |

                        @if($classe->statut)
                            <form
                                action="{{ route('classes.destroy', $classe) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Voulez-vous vraiment désactiver cette classe ?')"
                                >
                                    Désactiver
                                </button>
                            </form>
                        @else
                            <form
                                action="{{ route('classes.activer', $classe) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    onclick="return confirm('Voulez-vous réactiver cette classe ?')"
                                >
                                    Réactiver
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Aucune classe trouvée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        {{ $classes->links() }}
    </div>

</body>
</html>
