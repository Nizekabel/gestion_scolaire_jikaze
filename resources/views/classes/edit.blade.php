<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une classe - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Modifier la classe : {{ $classe->nom }}</h2>

    @if($errors->any())
        <div style="color: red;">
            <p>Veuillez corriger les erreurs suivantes :</p>
            @foreach($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('classes.update', $classe) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="niveau_id">Niveau :</label><br>
            <select name="niveau_id" id="niveau_id" required>
                <option value="">-- Sélectionner un niveau --</option>

                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}"
                        {{ old('niveau_id', $classe->niveau_id) == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="option_id">Option :</label><br>
            <select name="option_id" id="option_id">
                <option value="">Aucune option</option>

                @foreach($options as $option)
                    <option value="{{ $option->id }}"
                        {{ old('option_id', $classe->option_id) == $option->id ? 'selected' : '' }}>
                        {{ $option->nom }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="nom">Nom de la classe :</label><br>
            <input
                type="text"
                name="nom"
                id="nom"
                value="{{ old('nom', $classe->nom) }}"
                maxlength="255"
                required
            >
        </p>

        <p>
            <label for="description">Description :</label><br>
            <textarea
                name="description"
                id="description"
                rows="4"
                cols="40"
            >{{ old('description', $classe->description) }}</textarea>
        </p>

        <button type="submit">Enregistrer les modifications</button>

        <a href="{{ route('classes.index') }}">Annuler</a>
    </form>

</body>
</html>
