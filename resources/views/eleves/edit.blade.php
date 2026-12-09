<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un élève - Institut JIKAZE</title>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Gestion des élèves</h2>

    <h3>Modifier les informations de l'élève</h3>

    <p><strong>Matricule :</strong> {{ $eleve->matricule }}</p>

    @if($errors->any())
        <div style="color: red;">
            <h4>Veuillez corriger les erreurs suivantes :</h4>

            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('eleves.update', $eleve->id) }}" method="POST">

        @csrf
        @method('PUT')

        <h4>Informations personnelles</h4>

        <label for="nom">Nom :</label><br>
        <input
            type="text"
            name="nom"
            id="nom"
            value="{{ old('nom', $eleve->nom) }}"
            required
        >
        @error('nom')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="postnom">Postnom :</label><br>
        <input
            type="text"
            name="postnom"
            id="postnom"
            value="{{ old('postnom', $eleve->postnom) }}"
        >
        @error('postnom')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="prenom">Prénom :</label><br>
        <input
            type="text"
            name="prenom"
            id="prenom"
            value="{{ old('prenom', $eleve->prenom) }}"
            required
        >
        @error('prenom')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="date_naissance">Date de naissance :</label><br>
        <input
            type="date"
            name="date_naissance"
            id="date_naissance"
            value="{{ old('date_naissance', $eleve->date_naissance?->format('Y-m-d')) }}"
        >
        @error('date_naissance')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="lieu_naissance">Lieu de naissance :</label><br>
        <input
            type="text"
            name="lieu_naissance"
            id="lieu_naissance"
            value="{{ old('lieu_naissance', $eleve->lieu_naissance) }}"
        >
        @error('lieu_naissance')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="sexe">Sexe :</label><br>
        <select name="sexe" id="sexe" required>
            <option value="">-- Choisir --</option>

            <option value="M"
                {{ old('sexe', $eleve->sexe) === 'M' ? 'selected' : '' }}>
                Masculin
            </option>

            <option value="F"
                {{ old('sexe', $eleve->sexe) === 'F' ? 'selected' : '' }}>
                Féminin
            </option>
        </select>
        @error('sexe')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <h4>Coordonnées</h4>

        <label for="adresse">Adresse :</label><br>
        <input
            type="text"
            name="adresse"
            id="adresse"
            value="{{ old('adresse', $eleve->adresse) }}"
        >
        @error('adresse')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="telephone">Téléphone de l'élève :</label><br>
        <input
            type="text"
            name="telephone"
            id="telephone"
            value="{{ old('telephone', $eleve->telephone) }}"
        >
        @error('telephone')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <h4>Informations des parents</h4>

        <label for="nom_pere">Nom du père :</label><br>
        <input
            type="text"
            name="nom_pere"
            id="nom_pere"
            value="{{ old('nom_pere', $eleve->nom_pere) }}"
        >
        @error('nom_pere')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="nom_mere">Nom de la mère :</label><br>
        <input
            type="text"
            name="nom_mere"
            id="nom_mere"
            value="{{ old('nom_mere', $eleve->nom_mere) }}"
        >
        @error('nom_mere')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="telephone_parent">Téléphone du parent :</label><br>
        <input
            type="text"
            name="telephone_parent"
            id="telephone_parent"
            value="{{ old('telephone_parent', $eleve->telephone_parent) }}"
        >
        @error('telephone_parent')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <h4>Informations scolaires</h4>

        <label for="classe_id">Classe :</label><br>
        <select name="classe_id" id="classe_id" required>
            <option value="">-- Choisir une classe --</option>

            @foreach($classes as $classe)
                <option
                    value="{{ $classe->id }}"
                    {{ old('classe_id', $eleve->classe_id) == $classe->id ? 'selected' : '' }}
                >
                    {{ $classe->niveau->nom }}

                    @if($classe->option)
                        - {{ $classe->option->nom }}
                    @endif

                    - {{ $classe->nom }}
                </option>
            @endforeach
        </select>
        @error('classe_id')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <br>

    <a href="{{ route('eleves.show', $eleve->id) }}">
        Annuler et retourner à la fiche
    </a>

</body>
</html>
