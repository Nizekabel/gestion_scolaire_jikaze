<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiements des frais scolaires - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Liste des paiements des frais scolaires</h2>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('paiements_frais_scolaires.create') }}">
            Enregistrer un nouveau paiement
        </a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>N°</th>
                <th>Numéro du reçu</th>
                <th>Élève</th>
                <th>Type de frais</th>
                <th>Degré / Niveau</th>
                <th>Année scolaire</th>
                <th>Montant payé</th>
                <th>Date de paiement</th>
                <th>Mode de paiement</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($paiements as $paiement)
                <tr>
                    <td>{{ $loop->iteration + ($paiements->currentPage() - 1) * $paiements->perPage() }}</td>

                    <td>{{ $paiement->numero_recu }}</td>

                    <td>
                        {{ $paiement->inscription->eleve->nom }}
                        {{ $paiement->inscription->eleve->postnom }}
                        {{ $paiement->inscription->eleve->prenom }}
                    </td>

                    <td>
                        {{ $paiement->tarifFraisScolaire->typeFraisScolaire->nom }}
                    </td>

                    <td>
                        {{ $paiement->tarifFraisScolaire->niveau->nom }}
                    </td>

                    <td>
                        {{ $paiement->inscription->anneeScolaire->nom }}
                    </td>

                    <td>
                        {{ number_format($paiement->montant_paye, 2, ',', ' ') }}
                        {{ $paiement->devise }}
                    </td>

                    <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>

                    <td>
                        @if ($paiement->mode_paiement === 'especes')
                            Espèces
                        @elseif ($paiement->mode_paiement === 'banque')
                            Banque
                        @elseif ($paiement->mode_paiement === 'mobile_money')
                            Mobile Money
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('paiements_frais_scolaires.show', $paiement) }}">
                            Voir le reçu
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">
                        Aucun paiement enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        {{ $paiements->links() }}
    </div>

</body>
</html>
