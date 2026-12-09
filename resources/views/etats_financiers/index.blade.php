<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>État financier des élèves - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .conteneur {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .bouton {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            background: #2563eb;
            border: none;
            cursor: pointer;
        }

        .retour {
            background: #64748b;
        }

        .imprimer {
            background: #15803d;
        }

        .individuel {
            background: #0f766e;
            margin-top: 10px;
        }

        .filtres {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 15px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .champ {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            min-width: 180px;
        }

        label {
            font-weight: bold;
        }

        input, select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        .resume-financier {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .carte-total {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 18px;
        }

        .carte-total h3 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .ligne-total {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .ligne-total:last-child {
            border-bottom: none;
        }

        .solde {
            color: #dc2626;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eaf0f7;
        }

        .totaux {
            background: #f1f5f9;
            font-weight: bold;
            padding: 12px;
            border-radius: 5px;
        }

        .details {
            background: #fafafa;
            padding: 15px;
            margin: 10px 0 20px;
            border-left: 4px solid #2563eb;
            border-radius: 5px;
        }

        .aucune-donnee {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        .pagination {
            margin-top: 20px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .conteneur {
                max-width: 100%;
                padding: 0;
            }

            .actions,
            .filtres,
            .pagination,
            .individuel {
                display: none !important;
            }

            .carte-total {
                break-inside: avoid;
            }

            table {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>État financier des élèves</h1>

    {{-- Actions générales --}}
    <div class="actions">

        <a href="{{ route('paiements_frais_scolaires.index') }}"
           class="bouton retour">
            Retour aux paiements
        </a>

        <button type="button"
                onclick="window.print()"
                class="bouton imprimer">
            Imprimer
        </button>

    </div>

    {{-- Totaux généraux --}}
    <div class="resume-financier">

        @forelse($totauxGeneraux as $devise => $total)

            <div class="carte-total">

                <h3>Situation générale en {{ $devise }}</h3>

                <div class="ligne-total">
                    <span>Total attendu</span>
                    <strong>
                        {{ number_format($total['attendu'], 2, ',', ' ') }}
                    </strong>
                </div>

                <div class="ligne-total">
                    <span>Total encaissé</span>
                    <strong>
                        {{ number_format($total['paye'], 2, ',', ' ') }}
                    </strong>
                </div>

                <div class="ligne-total">
                    <span>Total impayé</span>
                    <strong class="solde">
                        {{ number_format($total['solde'], 2, ',', ' ') }}
                    </strong>
                </div>

            </div>

        @empty

            <p class="aucune-donnee">
                Aucune donnée financière disponible pour les filtres sélectionnés.
            </p>

        @endforelse

    </div>

    {{-- Formulaire de filtres --}}
    <form method="GET"
          action="{{ route('etats_financiers.index') }}"
          class="filtres">

        <div class="champ">

            <label for="annee_scolaire_id">Année scolaire</label>

            <select name="annee_scolaire_id" id="annee_scolaire_id">

                <option value="">Toutes les années</option>

                @foreach($anneesScolaires as $annee)

                    <option value="{{ $annee->id }}"
                        {{ request('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                        {{ $annee->nom }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="champ">

            <label for="recherche">Rechercher un élève</label>

            <input
                type="text"
                name="recherche"
                id="recherche"
                value="{{ request('recherche') }}"
                placeholder="Matricule ou nom de l'élève"
            >

        </div>

        <div class="champ">

            <label for="situation">Situation financière</label>

            <select name="situation" id="situation">

                <option value=""
                    {{ request('situation') == '' ? 'selected' : '' }}>
                    Toutes les situations
                </option>

                <option value="impayes"
                    {{ request('situation') === 'impayes' ? 'selected' : '' }}>
                    Élèves ayant un solde impayé
                </option>

            </select>

        </div>

        <button type="submit" class="bouton">
            Filtrer
        </button>

        <a href="{{ route('etats_financiers.index') }}"
           class="bouton retour">
            Réinitialiser
        </a>

    </form>

    {{-- Liste des élèves --}}
    <h2>Situation financière par élève</h2>

    @forelse($inscriptions as $inscription)

        <div class="details">

            <h3>
                {{ $inscription->eleve->nom }}
                {{ $inscription->eleve->postnom }}
                {{ $inscription->eleve->prenom }}
            </h3>

            <p>
                <strong>Matricule :</strong>
                {{ $inscription->eleve->matricule }}
            </p>

            <p>
                <strong>Classe :</strong>
                {{ $inscription->classe->nom }}
            </p>

            <p>
                <strong>Année scolaire :</strong>
                {{ $inscription->anneeScolaire->nom }}
            </p>

            {{-- Détails des frais --}}
            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Type de frais</th>
                            <th>Périodicité</th>
                            <th>Montant unitaire</th>
                            <th>Montant attendu</th>
                            <th>Montant payé</th>
                            <th>Solde</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($inscription->details_financiers as $detail)

                            <tr>
                                <td>{{ $detail['type_frais'] }}</td>

                                <td>{{ ucfirst($detail['periodicite']) }}</td>

                                <td>
                                    {{ number_format($detail['montant_unitaire'], 2, ',', ' ') }}
                                    {{ $detail['devise'] }}
                                </td>

                                <td>
                                    {{ number_format($detail['montant_attendu'], 2, ',', ' ') }}
                                    {{ $detail['devise'] }}
                                </td>

                                <td>
                                    {{ number_format($detail['montant_paye'], 2, ',', ' ') }}
                                    {{ $detail['devise'] }}
                                </td>

                                <td class="solde">
                                    {{ number_format($detail['solde'], 2, ',', ' ') }}
                                    {{ $detail['devise'] }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="aucune-donnee">
                                    Aucun tarif actif pour cet élève.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Totaux de l'élève --}}
            @foreach($inscription->totaux_financiers as $devise => $total)

                <p class="totaux">
                    Total attendu :
                    {{ number_format($total['attendu'], 2, ',', ' ') }}
                    {{ $devise }}
                    |
                    Total payé :
                    {{ number_format($total['paye'], 2, ',', ' ') }}
                    {{ $devise }}
                    |
                    Solde :
                    <span class="solde">
                        {{ number_format($total['solde'], 2, ',', ' ') }}
                        {{ $devise }}
                    </span>
                </p>

            @endforeach

            {{-- Accès à l'état financier individuel --}}
            <a href="{{ route('etats_financiers.eleve', $inscription->id) }}"
               class="bouton individuel">
                Voir l'état financier individuel
            </a>

        </div>

    @empty

        <p class="aucune-donnee">
            Aucun élève ne correspond aux critères sélectionnés.
        </p>

    @endforelse

    {{-- Pagination --}}
    <div class="pagination">
        {{ $inscriptions->links() }}
    </div>

</div>

</body>
</html>
