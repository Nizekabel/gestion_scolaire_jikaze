<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Nouvelle inscription annuelle</h2>

    <a href="{{ route('inscriptions.index') }}">
        Retour à la liste des inscriptions
    </a>

    <br><br>

    @if(session('error'))
        <div style="color: red;">
            {{ session('error') }}
        </div>
    @endif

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

    @if(!$annee)

        <p style="color: red;">
            Aucune année scolaire active. Impossible de procéder à une inscription.
        </p>

    @else

        <h3>Informations scolaires</h3>

        <p>
            <strong>Année scolaire :</strong>
            {{ $annee->nom }}
        </p>

        @if($eleves->isEmpty())

            <p>
                Aucun élève actif disponible pour une nouvelle inscription.
            </p>

        @else

            <form
                action="{{ route('inscriptions.store') }}"
                method="POST"
            >
                @csrf

                <h3>Informations de l'élève</h3>

                <label for="eleve_id">Élève :</label><br>

                <select name="eleve_id" id="eleve_id" required>
                    <option value="">-- Sélectionner un élève --</option>

                    @foreach($eleves as $eleve)
                        <option
                            value="{{ $eleve->id }}"
                            {{ old('eleve_id') == $eleve->id ? 'selected' : '' }}
                        >
                            {{ $eleve->matricule }} -
                            {{ $eleve->nom }}
                            {{ $eleve->postnom }}
                            {{ $eleve->prenom }}
                        </option>
                    @endforeach
                </select>

                <h3>Informations scolaires</h3>

                <label for="classe_id">Classe :</label><br>

                <select name="classe_id" id="classe_id" required>
                    <option value="">-- Sélectionner une classe --</option>

                    @foreach($classes as $classe)
                        <option
                            value="{{ $classe->id }}"
                            {{ old('classe_id', '') == $classe->id ? 'selected' : '' }}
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
                    value="{{ old('date_inscription', date('Y-m-d')) }}"
                    required
                >

                <br><br>

                <button type="submit">
                    Enregistrer l'inscription
                </button>

            </form>

        @endif

    @endif

</body>
</html>
