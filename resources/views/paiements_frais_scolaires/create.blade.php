<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrer un paiement - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Enregistrer un paiement des frais scolaires</h2>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paiements_frais_scolaires.store') }}" method="POST">
        @csrf

        <div>
            <label for="inscription_id">Élève et inscription :</label><br>
            <select name="inscription_id" id="inscription_id" required>
                <option value="">-- Sélectionner un élève --</option>

                @foreach ($inscriptions as $inscription)
                    <option value="{{ $inscription->id }}"
                        {{ old('inscription_id') == $inscription->id ? 'selected' : '' }}>
                        {{ $inscription->eleve->matricule }} -
                        {{ $inscription->eleve->nom }}
                        {{ $inscription->eleve->postnom }}
                        {{ $inscription->eleve->prenom }}
                        | {{ $inscription->classe->niveau->nom }}
                        {{ $inscription->classe->nom }}
                        | {{ $inscription->anneeScolaire->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="tarif_frais_scolaire_id">Type de frais / Tarif :</label><br>
            <select name="tarif_frais_scolaire_id" id="tarif_frais_scolaire_id" required>
                <option value="">-- Sélectionner un tarif --</option>

                @foreach ($tarifs as $tarif)
                    <option value="{{ $tarif->id }}"
                        {{ old('tarif_frais_scolaire_id') == $tarif->id ? 'selected' : '' }}>
                        {{ $tarif->typeFraisScolaire->nom }}
                        | {{ $tarif->niveau->nom }}
                        | {{ $tarif->anneeScolaire->nom }}
                        | {{ number_format($tarif->montant, 2, ',', ' ') }}
                        {{ $tarif->devise }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="date_paiement">Date du paiement :</label><br>
            <input
                type="date"
                name="date_paiement"
                id="date_paiement"
                value="{{ old('date_paiement', date('Y-m-d')) }}"
                max="{{ date('Y-m-d') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="montant_paye">Montant payé :</label><br>
            <input
                type="number"
                name="montant_paye"
                id="montant_paye"
                min="0.01"
                step="0.01"
                value="{{ old('montant_paye') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="mode_paiement">Mode de paiement :</label><br>
            <select name="mode_paiement" id="mode_paiement" required>
                <option value="">-- Sélectionner --</option>
                <option value="especes" {{ old('mode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                <option value="banque" {{ old('mode_paiement') == 'banque' ? 'selected' : '' }}>Banque</option>
                <option value="mobile_money" {{ old('mode_paiement') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
            </select>
        </div>

        <br>

        <div>
            <label for="reference_transaction">Référence de transaction (facultatif) :</label><br>
            <input
                type="text"
                name="reference_transaction"
                id="reference_transaction"
                value="{{ old('reference_transaction') }}"
            >
        </div>

        <br>

        <div>
            <label for="observation">Observation (facultatif) :</label><br>
            <textarea name="observation" id="observation" rows="4">{{ old('observation') }}</textarea>
        </div>

        <br>

        <button type="submit">Enregistrer le paiement</button>
    </form>

    <p>
        <a href="{{ route('paiements_frais_scolaires.index') }}">Retour à la liste des paiements</a>
    </p>

</body>
</html>
