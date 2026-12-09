<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarifs des frais scolaires - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Liste des tarifs des frais scolaires</h2>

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

    <p>
        <a href="{{ route('tarifs_frais_scolaires.create') }}">
            Ajouter un tarif
        </a>
    </p>

    @if($tarifs->count() > 0)

        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Type de frais</th>
                    <th>Degré / Niveau</th>
                    <th>Année scolaire</th>
                    <th>Montant</th>
                    <th>Périodicité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($tarifs as $tarif)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $tarif->typeFraisScolaire->nom }}
                        </td>

                        <td>
                            {{ $tarif->niveau->nom }}
                        </td>

                        <td>
                            {{ $tarif->anneeScolaire->nom }}
                        </td>

                        <td>
                            {{ number_format((float) $tarif->montant, 2, ',', ' ') }}
                            {{ $tarif->devise }}
                        </td>

                        <td>{{ ucfirst($tarif->periodicite) }}</td>

                        <td>
                            {{ $tarif->statut ? 'Actif' : 'Inactif' }}
                        </td>

                        <td>
                            <a href="{{ route('tarifs_frais_scolaires.show', $tarif->id) }}">
                                Voir
                            </a>

                            |

                            <a href="{{ route('tarifs_frais_scolaires.edit', $tarif->id) }}">
                                Modifier
                            </a>

                            |

                            <form action="{{ route('tarifs_frais_scolaires.destroy', $tarif->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce tarif ?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            {{ $tarifs->links() }}
        </div>

    @else

        <p>Aucun tarif scolaire enregistré.</p>

    @endif

</body>
</html>
