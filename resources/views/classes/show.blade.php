<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la classe - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Détails de la classe : {{ $classe->nom }}</h2>

    <h3>Informations générales</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Nom de la classe</th>
            <td>{{ $classe->nom }}</td>
        </tr>
        <tr>
            <th>Niveau</th>
            <td>{{ $classe->niveau->nom ?? 'Non défini' }}</td>
        </tr>
        <tr>
            <th>Option</th>
            <td>{{ $classe->option->nom ?? 'Aucune option' }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $classe->description ?? 'Aucune description' }}</td>
        </tr>
        <tr>
            <th>Statut</th>
            <td>{{ $classe->statut ? 'Active' : 'Inactive' }}</td>
        </tr>
        <tr>
            <th>Nombre d'inscriptions</th>
            <td>{{ $classe->inscriptions->count() }}</td>
        </tr>
    </table>

    <h3>Inscriptions associées à cette classe</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Matricule</th>
                <th>Nom de l'élève</th>
                <th>Postnom</th>
                <th>Prénom</th>
                <th>Année scolaire</th>
                <th>Statut de l'inscription</th>
            </tr>
        </thead>

        <tbody>
            @forelse($classe->inscriptions as $inscription)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $inscription->eleve->matricule ?? 'Non renseigné' }}</td>
                    <td>{{ $inscription->eleve->nom ?? 'Non renseigné' }}</td>
                    <td>{{ $inscription->eleve->postnom ?? 'Non renseigné' }}</td>
                    <td>{{ $inscription->eleve->prenom ?? 'Non renseigné' }}</td>
                    <td>{{ $inscription->anneeScolaire->nom ?? 'Non renseignée' }}</td>
                    <td>{{ $inscription->statut ?? 'Non renseigné' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Aucune inscription associée à cette classe.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('classes.index') }}">Retour à la liste des classes</a>
        |
        <a href="{{ route('classes.edit', $classe) }}">Modifier cette classe</a>
    </p>

</body>
</html>