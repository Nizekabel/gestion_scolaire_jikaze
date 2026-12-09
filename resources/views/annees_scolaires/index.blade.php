<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Années scolaires - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Gestion des années scolaires</h2>

    <a href="{{ route('annees_scolaires.create') }}">
        Ajouter une année scolaire
    </a>

    <br><br>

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

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Année scolaire</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($annees as $annee)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $annee->nom }}</td>

                    <td>{{ $annee->date_debut->format('d/m/Y') }}</td>

                    <td>{{ $annee->date_fin->format('d/m/Y') }}</td>

                    <td>
                        @if($annee->statut)
                            <strong style="color: green;">Active</strong>
                        @else
                            <span style="color: red;">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('annees_scolaires.show', $annee->id) }}">
                            Voir
                        </a>

                        |

                        <a href="{{ route('annees_scolaires.edit', $annee->id) }}">
                            Modifier
                        </a>

                        @if(!$annee->statut)
                            |

                            <form
                                action="{{ route('annees_scolaires.activer', $annee->id) }}"
                                method="POST"
                                style="display: inline;"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    Activer
                                </button>
                            </form>
                        @else
                            |
                            <strong>Année en cours</strong>
                        @endif

                        |

                        <form
                            action="{{ route('annees_scolaires.destroy', $annee->id) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette année scolaire ?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6">
                        Aucune année scolaire enregistrée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
