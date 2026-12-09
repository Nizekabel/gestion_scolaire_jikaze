<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une matière - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .conteneur {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .sous-titre {
            color: #64748b;
            margin-bottom: 25px;
        }

        .champ {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .obligatoire {
            color: #dc2626;
        }

        .erreur {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .erreurs {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .bouton {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 14px;
        }

        .enregistrer {
            background: #15803d;
        }

        .retour {
            background: #64748b;
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>Modifier une matière</h1>

    <p class="sous-titre">
        INSTITUT JIKAZE – Gestion des matières scolaires
    </p>

    @if($errors->any())
        <div class="erreurs">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">

        @csrf
        @method('PUT')

        {{-- Code --}}
        <div class="champ">

            <label for="code">
                Code de la matière <span class="obligatoire">*</span>
            </label>

            <input
                type="text"
                id="code"
                name="code"
                value="{{ old('code', $matiere->code) }}"
                maxlength="30"
                required
            >

            @error('code')
                <div class="erreur">{{ $message }}</div>
            @enderror

        </div>

        {{-- Nom --}}
        <div class="champ">

            <label for="nom">
                Nom de la matière <span class="obligatoire">*</span>
            </label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="{{ old('nom', $matiere->nom) }}"
                maxlength="255"
                required
            >

            @error('nom')
                <div class="erreur">{{ $message }}</div>
            @enderror

        </div>

        {{-- Description --}}
        <div class="champ">

            <label for="description">Description (facultative)</label>

            <textarea
                id="description"
                name="description"
            >{{ old('description', $matiere->description) }}</textarea>

            @error('description')
                <div class="erreur">{{ $message }}</div>
            @enderror

        </div>

        <div class="actions">

            <button type="submit" class="bouton enregistrer">
                Enregistrer les modifications
            </button>

            <a href="{{ route('matieres.show', $matiere->id) }}"
               class="bouton retour">
                Annuler
            </a>

        </div>

    </form>

</div>

</body>
</html>
