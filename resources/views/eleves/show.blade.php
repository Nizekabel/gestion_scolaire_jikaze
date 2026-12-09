<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche de l'élève - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Fiche individuelle de l'élève</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <h3>Informations personnelles</h3>

    <p><strong>Matricule :</strong> {{ $eleve->matricule }}</p>
    <p><strong>Nom :</strong> {{ $eleve->nom }}</p>
    <p><strong>Postnom :</strong> {{ $eleve->postnom }}</p>
    <p><strong>Prénom :</strong> {{ $eleve->prenom }}</p>
    <p><strong>Date de naissance :</strong> {{ $eleve->date_naissance?->format('d/m/Y') }}</p>
    <p><strong>Lieu de naissance :</strong> {{ $eleve->lieu_naissance }}</p>
    <p><strong>Sexe :</strong> {{ $eleve->sexe === 'M' ? 'Masculin' : 'Féminin' }}</p>

    <h3>Coordonnées</h3>

    <p><strong>Adresse :</strong> {{ $eleve->adresse }}</p>
    <p><strong>Téléphone :</strong> {{ $eleve->telephone }}</p>

    <h3>Informations des parents</h3>

    <p><strong>Nom du père :</strong> {{ $eleve->nom_pere }}</p>
    <p><strong>Nom de la mère :</strong> {{ $eleve->nom_mere }}</p>
    <p><strong>Téléphone du parent :</strong> {{ $eleve->telephone_parent }}</p>

    <h3>Informations scolaires</h3>

    <p><strong>Niveau :</strong> {{ $eleve->classe->niveau->nom }}</p>

    <p><strong>Option :</strong>
        {{ $eleve->classe->option?->nom ?? 'Aucune option' }}
    </p>

    <p><strong>Classe :</strong> {{ $eleve->classe->nom }}</p>

    <p><strong>Statut :</strong>
        {{ $eleve->statut ? 'Actif' : 'Inactif' }}
    </p>

    <hr>

    <h3>Historique scolaire</h3>

    <p>
        <a href="{{ route('historiques_scolaires.show', $eleve->id) }}">
            Consulter l'historique scolaire de cet élève
        </a>
    </p>

    <hr>

    @if($eleve->statut)

        <a href="{{ route('eleves.edit', $eleve->id) }}">
            <button type="button">Modifier les informations</button>
        </a>

        <br><br>

        <form action="{{ route('eleves.destroy', $eleve->id) }}"
              method="POST"
              onsubmit="return confirm('Voulez-vous vraiment désactiver ce dossier ?')">

            @csrf
            @method('DELETE')

            <button type="submit">Désactiver le dossier</button>

        </form>

    @else

        <p>Ce dossier est actuellement désactivé.</p>

    @endif

    <br>

    <a href="{{ route('eleves.index') }}">Retour à la liste des élèves</a>

</body>
</html>
