<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un tarif - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Ajouter un tarif de frais scolaire</h2>

    <a href="{{ route('tarifs_frais_scolaires.index') }}">
        Retour à la liste des tarifs
    </a>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tarifs_frais_scolaires.store') }}" method="POST">

        @csrf

        <div>
            <label>Type de frais scolaire :</label><br>

            <select name="type_frais_scolaire_id" required>
                <option value="">-- Choisir un type de frais --</option>

                @foreach($typesFrais as $type)
                    <option value="{{ $type->id }}"
                        {{ old('type_frais_scolaire_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Degré / Niveau :</label><br>

            <select name="niveau_id" required>
                <option value="">-- Choisir un degré / niveau --</option>

                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}"
                        {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Année scolaire :</label><br>

            <select name="annee_scolaire_id" required>
                <option value="">-- Choisir une année scolaire --</option>

                @foreach($anneesScolaires as $annee)
                    <option value="{{ $annee->id }}"
                        {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                        {{ $annee->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Montant :</label><br>
            <input type="number"
                   name="montant"
                   step="0.01"
                   min="0.01"
                   value="{{ old('montant') }}"
                   required>
        </div>

        <br>

        <div>
            <label>Devise :</label><br>

            <select name="devise" required>
                <option value="CDF" {{ old('devise', 'CDF') == 'CDF' ? 'selected' : '' }}>
                    Franc congolais (CDF)
                </option>

                <option value="USD" {{ old('devise') == 'USD' ? 'selected' : '' }}>
                    Dollar américain (USD)
                </option>
            </select>
        </div>

        <br>

        <div>
            <label>Périodicité :</label><br>

            <select name="periodicite" required>
                <option value="annuelle" {{ old('periodicite', 'annuelle') == 'annuelle' ? 'selected' : '' }}>
                    Annuelle
                </option>

                <option value="trimestrielle" {{ old('periodicite') == 'trimestrielle' ? 'selected' : '' }}>
                    Trimestrielle
                </option>

                <option value="mensuelle" {{ old('periodicite') == 'mensuelle' ? 'selected' : '' }}>
                    Mensuelle
                </option>

                <option value="unique" {{ old('periodicite') == 'unique' ? 'selected' : '' }}>
                    Paiement unique
                </option>
            </select>
        </div>

        <br>

        <div>
            <label>Référence officielle autorisant le tarif :</label><br>

            <textarea name="reference_officielle" rows="3" cols="40">{{ old('reference_officielle') }}</textarea>
        </div>

        <br>

        <div>
            <label>Date de la référence officielle :</label><br>

            <input type="date"
                   name="date_reference"
                   value="{{ old('date_reference') }}">
        </div>

        <br>

        <div>
            <label>Statut :</label><br>

            <select name="statut" required>
                <option value="1" {{ old('statut', '1') == '1' ? 'selected' : '' }}>
                    Actif
                </option>

                <option value="0" {{ old('statut') == '0' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>
        </div>

        <br>

        <button type="submit">Enregistrer le tarif</button>

    </form>

</body>
</html>
