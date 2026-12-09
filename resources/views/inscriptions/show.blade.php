<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'inscription - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Détails de l'inscription annuelle</h2>

    <a href="{{ route('inscriptions.index') }}">
        Retour à la liste des inscriptions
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

    <hr>

    <h3>Informations de l'élève</h3>

    <p>
        <strong>Matricule :</strong>
        {{ $inscription->eleve->matricule }}
    </p>

    <p>
        <strong>Nom complet :</strong>
        {{ $inscription->eleve->nom }}
        {{ $inscription->eleve->postnom }}
        {{ $inscription->eleve->prenom }}
    </p>

    <h3>Informations scolaires</h3>

    <p>
        <strong>Année scolaire :</strong>
        {{ $inscription->anneeScolaire->nom }}
    </p>

    <p>
        <strong>Niveau :</strong>
        {{ $inscription->classe->niveau->nom }}
    </p>

    <p>
        <strong>Option :</strong>
        {{ $inscription->classe->option->nom ?? 'Aucune option' }}
    </p>

    <p>
        <strong>Classe :</strong>
        {{ $inscription->classe->nom }}
    </p>

    <p>
        <strong>Date d'inscription :</strong>
        {{ $inscription->date_inscription->format('d/m/Y') }}
    </p>

    <p>
        <strong>Statut :</strong>

        @if($inscription->statut === 'active')
            <strong style="color: green;">
                Active
            </strong>
        @else
            <strong style="color: red;">
                Annulée
            </strong>
        @endif
    </p>

    @if($inscription->statut === 'active')
        <hr>

        <h3>Actions</h3>

        <p>
            <a href="{{ route('changements_classes.create', $inscription->id) }}">
                Changer de classe
            </a>
        </p>

        <p>
            <a href="{{ route('certificats_inscriptions.show', $inscription->id) }}">
                Imprimer le certificat d'inscription
            </a>
        </p>
    @endif

</body>
</html>
