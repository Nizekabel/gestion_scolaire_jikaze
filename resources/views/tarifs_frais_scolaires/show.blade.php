<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du tarif - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Détails du tarif scolaire</h2>

    <a href="{{ route('tarifs_frais_scolaires.index') }}">
        Retour à la liste des tarifs
    </a>

    <hr>

    <p>
        <strong>Type de frais :</strong>
        {{ $tarif->typeFraisScolaire->nom }}
    </p>

    <p>
        <strong>Degré / Niveau :</strong>
        {{ $tarif->niveau->nom }}
    </p>

    <p>
        <strong>Année scolaire :</strong>
        {{ $tarif->anneeScolaire->nom }}
    </p>

    <p>
        <strong>Montant :</strong>
        {{ number_format((float) $tarif->montant, 2, ',', ' ') }}
        {{ $tarif->devise }}
    </p>

    <p>
        <strong>Périodicité :</strong>
        {{ ucfirst($tarif->periodicite) }}
    </p>

    <p>
        <strong>Référence officielle :</strong>
        {{ $tarif->reference_officielle ?: 'Non renseignée' }}
    </p>

    <p>
        <strong>Date de la référence :</strong>

        {{ $tarif->date_reference
            ? $tarif->date_reference->format('d/m/Y')
            : 'Non renseignée' }}
    </p>

    <p>
        <strong>Statut :</strong>
        {{ $tarif->statut ? 'Actif' : 'Inactif' }}
    </p>

    <p>
        <strong>Date de création :</strong>
        {{ $tarif->created_at->format('d/m/Y H:i') }}
    </p>

    <p>
        <strong>Dernière modification :</strong>
        {{ $tarif->updated_at->format('d/m/Y H:i') }}
    </p>

    <hr>

    <a href="{{ route('tarifs_frais_scolaires.edit', $tarif->id) }}">
        Modifier ce tarif
    </a>

</body>
</html>
