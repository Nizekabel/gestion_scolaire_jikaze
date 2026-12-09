<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique scolaire - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Historique scolaire de l'élève</h2>

    <p>
        <a href="{{ route('eleves.show', $eleve->id) }}">
            Retour au dossier de l'élève
        </a>
    </p>

    <hr>

    <h3>Informations de l'élève</h3>

    <p><strong>Matricule :</strong> {{ $eleve->matricule }}</p>
    <p><strong>Nom :</strong> {{ $eleve->nom }}</p>
    <p><strong>Postnom :</strong> {{ $eleve->postnom ?? '-' }}</p>
    <p><strong>Prénom :</strong> {{ $eleve->prenom }}</p>

    <hr>

    <h3>Parcours scolaire</h3>

    @if($inscriptions->isEmpty())
        <p>Aucune inscription scolaire enregistrée pour cet élève.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Année scolaire</th>
                    <th>Niveau</th>
                    <th>Option</th>
                    <th>Classe</th>
                    <th>Date d'inscription</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>
                @foreach($inscriptions as $inscription)
                    <tr>
                        <td>{{ $inscription->anneeScolaire->nom }}</td>
                        <td>{{ $inscription->classe->niveau->nom }}</td>
                        <td>{{ $inscription->classe->option->nom ?? '-' }}</td>
                        <td>{{ $inscription->classe->nom }}</td>
                        <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                        <td>{{ $inscription->statut }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <h3>Historique des changements de classe</h3>

    @if($changements->isEmpty())
        <p>Aucun changement de classe enregistré pour cet élève.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Année scolaire</th>
                    <th>Ancienne classe</th>
                    <th>Nouvelle classe</th>
                    <th>Date du changement</th>
                    <th>Motif</th>
                </tr>
            </thead>

            <tbody>
                @foreach($changements as $changement)
                    <tr>
                        <td>{{ $changement->anneeScolaire->nom }}</td>

                        <td>
                            {{ $changement->ancienneClasse->niveau->nom }}
                            -
                            {{ $changement->ancienneClasse->option->nom ?? '' }}
                            {{ $changement->ancienneClasse->nom }}
                        </td>

                        <td>
                            {{ $changement->nouvelleClasse->niveau->nom }}
                            -
                            {{ $changement->nouvelleClasse->option->nom ?? '' }}
                            {{ $changement->nouvelleClasse->nom }}
                        </td>

                        <td>{{ $changement->date_changement->format('d/m/Y') }}</td>

                        <td>{{ $changement->motif ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
