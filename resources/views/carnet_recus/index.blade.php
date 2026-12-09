<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carnet des reçus - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1, h2 {
            color: #1f3b5b;
        }

        h1 {
            margin-top: 0;
        }

        h2 {
            margin-top: 30px;
            font-size: 20px;
        }

        .resume {
            background: #e8f2ff;
            padding: 18px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .resume strong {
            font-size: 22px;
            color: #174d80;
        }

        .resume p {
            margin: 5px 0;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            align-items: end;
        }

        .champ {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        input, select {
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button, .bouton {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button {
            background: #1f5f99;
            color: white;
        }

        .reset {
            background: #777;
            color: white;
        }

        .imprimer {
            background: #25834b;
            color: white;
            margin-bottom: 15px;
        }

        .excel {
            background: #198754;
            color: white;
            margin-bottom: 15px;
            margin-left: 8px;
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
            border: 1px solid #ddd;
            padding: 11px;
            text-align: left;
        }

        th {
            background: #1f3b5b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f7f9fc;
        }

        .action {
            color: #1f5f99;
            font-weight: bold;
            text-decoration: none;
        }

        .pagination {
            margin-top: 20px;
        }

        .retour {
            display: inline-block;
            margin-bottom: 20px;
            color: #1f5f99;
            text-decoration: none;
        }

        .recapitulatif {
            margin-bottom: 30px;
        }

        .recapitulatif tfoot {
            font-weight: bold;
            background: #e8f2ff;
        }

        .aucune-donnee {
            text-align: center;
            color: #777;
        }

        @media print {
            form, .action, .pagination, .retour, .imprimer, .excel {
                display: none !important;
            }

            body {
                background: white;
                padding: 0;
            }

            .container {
                padding: 0;
                max-width: 100%;
            }

            .table-responsive {
                overflow: visible;
            }

            table {
                font-size: 10px;
            }

            th, td {
                padding: 6px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('paiements_frais_scolaires.index') }}" class="retour">
        ← Retour aux paiements
    </a>

    <h1>Carnet des reçus</h1>

    <p>Institut JIKAZE - Registre des paiements des frais scolaires</p>

    <!-- Résumé général -->
    <div class="resume">
        <p>Nombre de reçus trouvés : <strong>{{ $paiements->total() }}</strong></p>

        <p>Total encaissé selon les filtres :</p>

        <strong>
            {{ number_format((float) $totalEncaisse, 2, ',', ' ') }}
            CDF
        </strong>
    </div>

    <!-- Formulaire de recherche et de filtrage -->
    <form method="GET" action="{{ route('carnet_recus.index') }}">

        <div class="champ">
            <label>Recherche</label>
            <input
                type="text"
                name="recherche"
                value="{{ request('recherche') }}"
                placeholder="N° reçu, nom ou matricule"
            >
        </div>

        <div class="champ">
            <label>Date début</label>
            <input
                type="date"
                name="date_debut"
                value="{{ request('date_debut') }}"
            >
        </div>

        <div class="champ">
            <label>Date fin</label>
            <input
                type="date"
                name="date_fin"
                value="{{ request('date_fin') }}"
            >
        </div>

        <div class="champ">
            <label>Type de frais</label>
            <select name="type_frais_scolaire_id">
                <option value="">Tous les types de frais</option>

                @foreach($typesFrais as $type)
                    <option
                        value="{{ $type->id }}"
                        {{ request('type_frais_scolaire_id') == $type->id ? 'selected' : '' }}
                    >
                        {{ $type->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label>Classe</label>
            <select name="classe_id">
                <option value="">Toutes les classes</option>

                @foreach($classes as $classe)
                    <option
                        value="{{ $classe->id }}"
                        {{ request('classe_id') == $classe->id ? 'selected' : '' }}
                    >
                        {{ $classe->niveau->nom }} - {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Rechercher</button>

        <a href="{{ route('carnet_recus.index') }}" class="bouton reset">
            Réinitialiser
        </a>

    </form>

    <!-- Boutons d'impression et d'exportation -->
    <button type="button" class="imprimer" onclick="window.print()">
        Imprimer le carnet
    </button>

    <a
        href="{{ route('carnet_recus.exporter', request()->except('page')) }}"
        class="bouton excel"
    >
        Exporter en Excel
    </a>

    <!-- Récapitulatif par type de frais -->
    <div class="recapitulatif">

        <h2>Récapitulatif des encaissements par type de frais</h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Type de frais</th>
                        <th>Nombre de reçus</th>
                        <th>Total encaissé</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recapitulatif as $ligne)
                        <tr>
                            <td>{{ $ligne->nom }}</td>

                            <td>{{ $ligne->nombre_recus }}</td>

                            <td>
                                {{ number_format((float) $ligne->total_encaisse, 2, ',', ' ') }}
                                CDF
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="aucune-donnee">
                                Aucun encaissement à récapituler.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($recapitulatif->isNotEmpty())
                    <tfoot>
                        <tr>
                            <td>Total général</td>

                            <td>
                                {{ $recapitulatif->sum('nombre_recus') }}
                            </td>

                            <td>
                                {{ number_format((float) $recapitulatif->sum('total_encaisse'), 2, ',', ' ') }}
                                CDF
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

    </div>

    <!-- Tableau détaillé des reçus -->
    <h2>Liste détaillée des reçus</h2>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Numéro du reçu</th>
                    <th>Date</th>
                    <th>Matricule</th>
                    <th>Nom de l'élève</th>
                    <th>Classe</th>
                    <th>Type de frais</th>
                    <th>Montant payé</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($paiements as $index => $paiement)
                    <tr>
                        <td>{{ $paiements->firstItem() + $index }}</td>

                        <td>{{ $paiement->numero_recu }}</td>

                        <td>
                            {{ $paiement->date_paiement->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $paiement->inscription->eleve->matricule }}
                        </td>

                        <td>
                            {{ $paiement->inscription->eleve->nom }}
                            {{ $paiement->inscription->eleve->postnom }}
                            {{ $paiement->inscription->eleve->prenom }}
                        </td>

                        <td>
                            {{ $paiement->inscription->classe->nom }}
                        </td>

                        <td>
                            {{ $paiement->tarifFraisScolaire->typeFraisScolaire->nom }}
                        </td>

                        <td>
                            {{ number_format((float) $paiement->montant_paye, 2, ',', ' ') }}
                            {{ $paiement->devise }}
                        </td>

                        <td>
                            <a
                                href="{{ route('paiements_frais_scolaires.show', $paiement) }}"
                                class="action"
                            >
                                Voir le reçu
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Aucun reçu trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $paiements->links() }}
    </div>

</div>

</body>
</html>
