<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificat d'inscription - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #000;
        }

        .certificat {
            border: 2px solid #000;
            padding: 35px;
            max-width: 800px;
            margin: auto;
        }

        .entete {
            text-align: center;
        }

        .contenu {
            margin-top: 40px;
            line-height: 2;
            text-align: justify;
        }

        .signature {
            margin-top: 70px;
            text-align: right;
        }

        .actions {
            text-align: center;
            margin: 25px;
        }

        @media print {
            .actions {
                display: none;
            }

            body {
                margin: 0;
            }

            .certificat {
                border: 2px solid #000;
            }
        }
    </style>
</head>

<body>

    <div class="actions">
        <button onclick="window.print()">Imprimer le certificat</button>

        <a href="{{ route('inscriptions.show', $inscription->id) }}">
            Retour à l'inscription
        </a>
    </div>

    <div class="certificat">

        <div class="entete">
            <h2>INSTITUT JIKAZE</h2>
            <p>Établissement scolaire</p>

            <hr>

            <h2>CERTIFICAT D'INSCRIPTION</h2>
        </div>

        <div class="contenu">

            <p>
                Je soussigné(e), responsable de l'Institut JIKAZE,
                certifie que l'élève dont les informations suivent
                est régulièrement inscrit(e) dans notre établissement.
            </p>

            <p>
                <strong>Nom :</strong>
                {{ $inscription->eleve->nom }}
            </p>

            <p>
                <strong>Postnom :</strong>
                {{ $inscription->eleve->postnom ?? '-' }}
            </p>

            <p>
                <strong>Prénom :</strong>
                {{ $inscription->eleve->prenom }}
            </p>

            <p>
                <strong>Matricule :</strong>
                {{ $inscription->eleve->matricule }}
            </p>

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
                Le présent certificat est délivré à l'intéressé(e)
                pour servir et valoir ce que de droit.
            </p>

        </div>

        <div class="signature">
            <p>Fait à Kiwanja, le {{ now()->format('d/m/Y') }}</p>

            <br>

            <p>La Direction</p>
            <br><br>
            <p>________________________</p>
            <p>Signature et cachet</p>
        </div>

    </div>

</body>
</html>
