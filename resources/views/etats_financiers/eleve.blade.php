<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>État financier individuel - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #333;
            margin: 0;
            padding: 25px;
        }

        .conteneur {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 8px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .bouton {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            background: #2563eb;
        }

        .retour {
            background: #64748b;
        }

        .imprimer {
            background: #15803d;
        }

        .entete {
            text-align: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }

        .entete h1 {
            color: #1e3a8a;
            margin-bottom: 8px;
            font-size: 24px;
        }

        .entete p {
            margin: 5px 0;
        }

        .reference {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin: 20px 0;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }

        h2 {
            color: #1e3a8a;
            font-size: 17px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-top: 25px;
        }

        .informations {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .information {
            background: #f8fafc;
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #e2e8f0;
        }

        .information strong {
            display: block;
            margin-bottom: 5px;
            color: #475569;
            font-size: 13px;
        }

        .statut {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
        }

        .statut-ordre {
            color: #166534;
            background: #dcfce7;
        }

        .statut-partiel {
            color: #92400e;
            background: #fef3c7;
        }

        .statut-impaye {
            color: #991b1b;
            background: #fee2e2;
        }

        .statut-indefini {
            color: #475569;
            background: #e2e8f0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eaf0f7;
        }

        .montant {
            text-align: right;
            white-space: nowrap;
        }

        .solde {
            color: #dc2626;
            font-weight: bold;
        }

        .resume {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-top: 20px;
        }

        .carte {
            padding: 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #f8fafc;
        }

        .carte span {
            display: block;
            color: #64748b;
            margin-bottom: 8px;
        }

        .carte strong {
            font-size: 18px;
        }

        .date-edition {
            text-align: right;
            margin-top: 25px;
            font-size: 13px;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 65px;
            text-align: center;
        }

        .signature {
            padding-top: 10px;
            border-top: 1px solid #333;
            min-height: 75px;
        }

        .cachet {
            margin-top: 20px;
            text-align: center;
            border: 1px dashed #999;
            width: 180px;
            height: 100px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
            font-size: 13px;
        }

        .aucune-donnee {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .conteneur {
                padding: 15px;
            }

            .informations {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white;
                padding: 0;
            }

            .conteneur {
                max-width: 100%;
                padding: 0;
                border-radius: 0;
            }

            .actions {
                display: none !important;
            }

            .information,
            .carte {
                break-inside: avoid;
            }

            table {
                font-size: 10px;
            }

            .statut {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

@php
    // Calculer les montants cumulés, toutes devises séparées dans le résumé.
    $totalAttendu = collect($totaux)->sum('attendu');
    $totalPaye = collect($totaux)->sum('paye');
    $totalSolde = collect($totaux)->sum('solde');

    // Déterminer automatiquement la situation financière.
    if (empty($totaux)) {
        $statutFinancier = 'Tarifs non définis';
        $classeStatut = 'statut-indefini';
    } elseif ($totalSolde <= 0.009) {
        $statutFinancier = 'En ordre';
        $classeStatut = 'statut-ordre';
    } elseif ($totalPaye > 0.009) {
        $statutFinancier = 'Paiement partiel';
        $classeStatut = 'statut-partiel';
    } else {
        $statutFinancier = 'Non payé';
        $classeStatut = 'statut-impaye';
    }

    // Référence interne construite à partir de l'année et de l'inscription.
    $referenceDocument = 'EF-'
        . str_replace('-', '', $inscription->anneeScolaire->nom)
        . '-'
        . str_pad($inscription->id, 5, '0', STR_PAD_LEFT);
@endphp

<div class="conteneur">

    {{-- Boutons d'action --}}
    <div class="actions">

        <a href="{{ route('etats_financiers.index') }}"
           class="bouton retour">
            Retour aux états financiers
        </a>

        <button type="button"
                onclick="window.print()"
                class="bouton imprimer">
            Imprimer l'état financier
        </button>

    </div>

    {{-- En-tête --}}
    <div class="entete">

        <h1>INSTITUT JIKAZE</h1>

        <p><strong>Établissement public conventionné catholique</strong></p>

        <p>Kiwanja – Nord-Kivu</p>

        <h2>ÉTAT FINANCIER INDIVIDUEL DE L'ÉLÈVE</h2>

    </div>

    {{-- Référence du document --}}
    <div class="reference">

        <div>
            <strong>Référence du document :</strong>
            {{ $referenceDocument }}
        </div>

        <div>
            <strong>Année scolaire :</strong>
            {{ $inscription->anneeScolaire->nom }}
        </div>

    </div>

    {{-- Informations de l'élève --}}
    <h2>1. Informations de l'élève</h2>

    <div class="informations">

        <div class="information">
            <strong>Nom complet</strong>
            {{ $inscription->eleve->nom }}
            {{ $inscription->eleve->postnom }}
            {{ $inscription->eleve->prenom }}
        </div>

        <div class="information">
            <strong>Matricule</strong>
            {{ $inscription->eleve->matricule }}
        </div>

        <div class="information">
            <strong>Classe</strong>
            {{ $inscription->classe->nom }}
        </div>

        <div class="information">
            <strong>Année scolaire</strong>
            {{ $inscription->anneeScolaire->nom }}
        </div>

        <div class="information">
            <strong>Date d'inscription</strong>
            {{ $inscription->date_inscription
                ? \Carbon\Carbon::parse($inscription->date_inscription)->format('d/m/Y')
                : '-' }}
        </div>

        <div class="information">
            <strong>Statut de l'inscription</strong>
            Active
        </div>

        <div class="information">
            <strong>Situation financière</strong>

            <span class="statut {{ $classeStatut }}">
                {{ $statutFinancier }}
            </span>
        </div>

    </div>

    {{-- Détail des frais --}}
    <h2>2. Détail des frais scolaires</h2>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>Type de frais</th>
                    <th>Périodicité</th>
                    <th class="montant">Montant unitaire</th>
                    <th class="montant">Montant attendu</th>
                    <th class="montant">Montant payé</th>
                    <th class="montant">Solde</th>
                </tr>
            </thead>

            <tbody>

                @forelse($details as $detail)

                    <tr>
                        <td>{{ $detail['type_frais'] }}</td>

                        <td>{{ ucfirst($detail['periodicite']) }}</td>

                        <td class="montant">
                            {{ number_format($detail['montant_unitaire'], 2, ',', ' ') }}
                            {{ $detail['devise'] }}
                        </td>

                        <td class="montant">
                            {{ number_format($detail['montant_attendu'], 2, ',', ' ') }}
                            {{ $detail['devise'] }}
                        </td>

                        <td class="montant">
                            {{ number_format($detail['montant_paye'], 2, ',', ' ') }}
                            {{ $detail['devise'] }}
                        </td>

                        <td class="montant solde">
                            {{ number_format($detail['solde'], 2, ',', ' ') }}
                            {{ $detail['devise'] }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="aucune-donnee">
                            Aucun tarif actif n'est enregistré pour cette classe et cette année scolaire.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Résumé financier --}}
    <h2>3. Résumé financier</h2>

    @forelse($totaux as $devise => $total)

        <div class="resume">

            <div class="carte">
                <span>Total attendu</span>
                <strong>
                    {{ number_format($total['attendu'], 2, ',', ' ') }}
                    {{ $devise }}
                </strong>
            </div>

            <div class="carte">
                <span>Total encaissé</span>
                <strong>
                    {{ number_format($total['paye'], 2, ',', ' ') }}
                    {{ $devise }}
                </strong>
            </div>

            <div class="carte">
                <span>Solde restant</span>
                <strong class="solde">
                    {{ number_format($total['solde'], 2, ',', ' ') }}
                    {{ $devise }}
                </strong>
            </div>

        </div>

    @empty

        <p class="aucune-donnee">
            Aucun montant financier disponible.
        </p>

    @endforelse

    {{-- Date d'édition --}}
    <div class="date-edition">

        État financier édité le :
        {{ now()->format('d/m/Y à H:i') }}

    </div>

    {{-- Signatures et cachet --}}
    <div class="signatures">

        <div class="signature">
            Le Comptable
        </div>

        <div class="signature">
            La Direction

            <div class="cachet">
                Cachet de l'établissement
            </div>
        </div>

    </div>

</div>

</body>
</html>
