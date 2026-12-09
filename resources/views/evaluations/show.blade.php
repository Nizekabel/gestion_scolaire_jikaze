<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'évaluation - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            color: #243b53;
        }

        .ligne {
            padding: 13px 0;
            border-bottom: 1px solid #eee;
        }

        .libelle {
            display: inline-block;
            width: 220px;
            font-weight: bold;
        }

        .actions {
            margin-top: 25px;
        }

        a {
            display: inline-block;
            padding: 10px 15px;
            margin-right: 8px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            background: #2874a6;
        }

        .retour {
            background: #626567;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Détails de l'évaluation</h1>

    <div class="ligne">
        <span class="libelle">Titre :</span>
        {{ $evaluation->titre }}
    </div>

    <div class="ligne">
        <span class="libelle">Type :</span>
        {{ $evaluation->type }}
    </div>

    <div class="ligne">
        <span class="libelle">Année scolaire :</span>
        {{ $evaluation->periodeScolaire->anneeScolaire->nom }}
    </div>

    <div class="ligne">
        <span class="libelle">Période scolaire :</span>
        {{ $evaluation->periodeScolaire->nom }}
    </div>

    <div class="ligne">
        <span class="libelle">Classe :</span>
        {{ $evaluation->classe->nom }}
    </div>

    <div class="ligne">
        <span class="libelle">Matière :</span>
        {{ $evaluation->matiere->nom }}
    </div>

    <div class="ligne">
        <span class="libelle">Date :</span>
        {{ $evaluation->date_evaluation->format('d/m/Y') }}
    </div>

    <div class="ligne">
        <span class="libelle">Barème :</span>
        {{ $evaluation->bareme }} points
    </div>

    <div class="ligne">
        <span class="libelle">Coefficient :</span>
        {{ $evaluation->coefficient }}
    </div>

    <div class="ligne">
        <span class="libelle">Statut :</span>
        {{ $evaluation->statut ? 'Active' : 'Désactivée' }}
    </div>

    <div class="actions">
        <a href="{{ route('evaluations.edit', $evaluation) }}">
            Modifier
        </a>

        <a href="{{ route('evaluations.index') }}" class="retour">
            Retour à la liste
        </a>
    </div>

</div>

</body>
</html>