<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un type de frais - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Ajouter un type de frais scolaire</h2>

    <form action="{{ route('types_frais_scolaires.store') }}" method="POST">
        @csrf

        <div>
            <label for="nom">Nom du frais :</label><br>
            <input
                type="text"
                id="nom"
                name="nom"
                value="{{ old('nom') }}"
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
            >{{ old('description') }}</textarea>

            @error('description')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="statut">Statut :</label><br>
            <select id="statut" name="statut" required>
                <option value="1" {{ old('statut', '1') == '1' ? 'selected' : '' }}>
                    Actif
                </option>

                <option value="0" {{ old('statut') == '0' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>

            @error('statut')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Enregistrer</button>

        <a href="{{ route('types_frais_scolaires.index') }}">
            Annuler
        </a>
    </form>

</body>
</html>
