<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un type de frais - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Modifier un type de frais scolaire</h2>

    <form action="{{ route('types_frais_scolaires.update', $typeFrais) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="nom">Nom du frais :</label><br>
            <input
                type="text"
                id="nom"
                name="nom"
                value="{{ old('nom', $typeFrais->nom) }}"
                required
            >

            @error('nom')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="description">Description :</label><br>
            <textarea
                id="description"
                name="description"
                rows="4"
                cols="40"
            >{{ old('description', $typeFrais->description) }}</textarea>

            @error('description')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="statut">Statut :</label><br>
            <select id="statut" name="statut" required>
                <option value="1" {{ old('statut', $typeFrais->statut ? '1' : '0') == '1' ? 'selected' : '' }}>
                    Actif
                </option>

                <option value="0" {{ old('statut', $typeFrais->statut ? '1' : '0') == '0' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>

            @error('statut')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Enregistrer les modifications</button>

        <a href="{{ route('types_frais_scolaires.index') }}">
            Annuler
        </a>
    </form>

</body>
</html>
