<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de paiement - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        .recu {
            max-width: 750px;
            margin: auto;
            border: 1px solid #333;
            padding: 25px;
        }

        .entete {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .details {
            margin-top: 25px;
        }

        .ligne {
            margin-bottom: 12px;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
        }

        .actions {
            text-align: center;
            margin-top: 25px;
        }

        @media print {
            .actions {
                display: none;
            }

            body {
                margin: 0;
            }

            .recu {
                border: none;
            }
        }
    </style>
</head>

<body>

<div class="recu">

    <div class="entete">
        <h2>INSTITUT JIKAZE</h2>
        <p>Établissement public conventionné catholique</p>
        <p>Kiwanja - Nord-Kivu</p>

        <h3>REÇU DE PAIEMENT</h3>
        <h2>{{ $paiement->numero_recu }}</h2>
    </div>

    <div class="details">

        <div class="ligne">
            <strong>Date de paiement :</strong>
            {{ $paiement->date_paiement->format('d/m/Y') }}
        </div>

        <div class="ligne">
            <strong>Matricule de l'élève :</strong>
            {{ $paiement->inscription->eleve->matricule }}
        </div>

        <div class="ligne">
            <strong>Nom de l'élève :</strong>
            {{ $paiement->inscription->eleve->nom }}
            {{ $paiement->inscription->eleve->postnom }}
            {{ $paiement->inscription->eleve->prenom }}
        </div>

        <div class="ligne">
            <strong>Classe de l'élève :</strong>
            {{ $paiement->inscription->classe->nom }}
        </div>

        <div class="ligne">
            <strong>Degré / Niveau du tarif :</strong>
            {{ $paiement->tarifFraisScolaire->niveau->nom }}
        </div>

        <div class="ligne">
            <strong>Année scolaire :</strong>
            {{ $paiement->inscription->anneeScolaire->nom }}
        </div>

        <hr>

        <div class="ligne">
            <strong>Nature des frais :</strong>
            {{ $paiement->tarifFraisScolaire->typeFraisScolaire->nom }}
        </div>

        <div class="ligne">
            <strong>Montant payé :</strong>
            {{ number_format($paiement->montant_paye, 2, ',', ' ') }}
            {{ $paiement->devise }}
        </div>

        <div class="ligne">
            <strong>Mode de paiement :</strong>
            @if ($paiement->mode_paiement === 'especes')
                Espèces
            @elseif ($paiement->mode_paiement === 'banque')
                Banque
            @elseif ($paiement->mode_paiement === 'mobile_money')
                Mobile Money
            @endif
        </div>

        @if ($paiement->reference_transaction)
            <div class="ligne">
                <strong>Référence de transaction :</strong>
                {{ $paiement->reference_transaction }}
            </div>
        @endif

        @if ($paiement->observation)
            <div class="ligne">
                <strong>Observation :</strong>
                {{ $paiement->observation }}
            </div>
        @endif

    </div>

    <div class="signature">
        <div>
            <strong>Le caissier / comptable</strong>
            <p>Signature :</p>
        </div>

        <div>
            <strong>Le parent / élève</strong>
            <p>Signature :</p>
        </div>
    </div>

</div>

<div class="actions">
    <button onclick="window.print()">Imprimer le reçu</button>

    <a href="{{ route('paiements_frais_scolaires.index') }}">
        Retour à la liste
    </a>
</div>

</body>
</html>
