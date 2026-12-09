<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une inscription - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Modifier une inscription annuelle</h2>

    <a href="{{ route('inscriptions.index') }}">
        Retour à la liste des inscriptions
    </a>

    <br><br>

    @if($errors->any())
        <div style="color: red;">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('inscriptions.update', $inscription->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <h3>Informations de l'élève</h3>

        <p>
            <strong>Matricule :</strong>
            {{ $inscription->eleve->matricule }}
        </p>

        <p>
            <strong>Nom complet :</strong>
            {{ $inscription->eleve->nom }}
            {{ $inscription->eleve->postnom }}
            {{ $inscription->eleve->prenom }}
        </p>

        <h3>Informations scolaires</h3>

        <p>
            <strong>Année scolaire :</strong>
            {{ $inscription->anneeScolaire->nom }}
        </p>

        <label for="classe_id">Nouvelle classe :</label><br>

        <select name="classe_id" id="classe_id" required>
            <option value="">-- Sélectionner une classe --</option>

            @foreach($classes as $classe)
                <option
                    value="{{ $classe->id }}"
                    {{ old('classe_id', $inscription->classe_id) == $classe->id ? 'selected' : '' }}
                >
                    {{ $classe->niveau->nom }} -

                    @if($classe->option)
                        {{ $classe->option->nom }} -
                    @endif

                    {{ $classe->nom }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label for="date_inscription">Date d'inscription :</label><br>

        <input
            type="date"
            name="date_inscription"
            id="date_inscription"
            value="{{ old('date_inscription', $inscription->date_inscription->format('Y-m-d')) }}"
            required
        >

        <br><br>

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

</body>
</html>