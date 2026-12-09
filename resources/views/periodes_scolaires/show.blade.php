<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la période - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 { color: #243b53; }

        .detail {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .detail strong {
            display: inline-block;
            width: 190px;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 13px;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 16px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

        .btn-primary { background: #2563eb; }
        .btn-secondary { background: #64748b; }
    </style>
</head>

<body>

<div class="container">

    <h1>Détails de la période scolaire</h1>

    <div class="detail">
        <strong>Année scolaire :</strong>
        {{ $periode->anneeScolaire->nom }}
    </div>

    <div class="detail">
        <strong>Numéro :</strong>
        Période {{ $periode->numero }}
    </div>

    <div class="detail">
        <strong>Semestre :</strong>
        {{ $periode->semestre == 1 ? 'Premier semestre' : 'Deuxième semestre' }}
    </div>

    <div class="detail">
        <strong>Nom :</strong>
        {{ $periode->nom }}
    </div>

    <div class="detail">
        <strong>Date de début :</strong>
        {{ $periode->date_debut->format('d/m/Y') }}
    </div>

    <div class="detail">
        <strong>Date de fin :</strong>
        {{ $periode->date_fin->format('d/m/Y') }}
    </div>

    <div class="detail">
        <strong>Statut :</strong>

        @if($periode->statut)
            <span class="badge active">Active</span>
        @else
            <span class="badge inactive">Inactive</span>
        @endif
    </div>

    <div class="buttons">
        <a href="{{ route('periodes_scolaires.edit', $periode) }}"
           class="btn btn-primary">
            Modifier
        </a>

        <a href="{{ route('periodes_scolaires.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>
    </div>

</div>

</body>
</html>
