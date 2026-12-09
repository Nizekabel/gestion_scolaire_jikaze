<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'année scolaire - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Détails de l'année scolaire</h2>

    <a href="{{ route('annees_scolaires.index') }}">Retour à la liste</a>
    |
    <a href="{{ route('annees_scolaires.edit', $annee->id) }}">Modifier</a>

    <hr>

    <p><strong>Année scolaire :</strong> {{ $annee->nom }}</p>

    <p>
        <strong>Date de début :</strong>
        {{ $annee->date_debut->format('d/m/Y') }}
    </p>

    <p>
        <strong>Date de fin :</strong>
        {{ $annee->date_fin->format('d/m/Y') }}
    </p>

    <p>
        <strong>Statut :</strong>
        {{ $annee->statut ? 'Active' : 'Inactive' }}
    </p>

</body>
</html>
