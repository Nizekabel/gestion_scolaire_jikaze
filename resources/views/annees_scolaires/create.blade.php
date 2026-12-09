<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une année scolaire - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Ajouter une année scolaire</h2>

    <a href="{{ route('annees_scolaires.index') }}">
        Retour à la liste
    </a>

    <br><br>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('annees_scolaires.store') }}" method="POST">

        @csrf

        <div>
            <label for="nom">Année scolaire :</label><br>
            <input
                type="text"
                id="nom"
                name="nom"
                value="{{ old('nom') }}"
                placeholder="Exemple : 2026-2027"
                required
            >
        </div>

        <br>

        <div>
            <label for="date_debut">Date de début :</label><br>
            <input
                type="date"
                id="date_debut"
                name="date_debut"
                value="{{ old('date_debut') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="date_fin">Date de fin :</label><br>
            <input
                type="date"
                id="date_fin"
                name="date_fin"
                value="{{ old('date_fin') }}"
                required
            >
        </div>

        <br>

        <button type="submit">
            Enregistrer l'année scolaire
        </button>

    </form>

</body>
</html>
