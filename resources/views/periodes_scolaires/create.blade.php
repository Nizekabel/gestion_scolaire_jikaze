
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une période - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 { color: #243b53; }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .help {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 18px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary { background: #2563eb; }
        .btn-secondary { background: #64748b; }
    </style>
</head>

<body>

<div class="container">

    <h1>Ajouter une période scolaire</h1>

    <p class="description">
        Définissez les dates de chaque période selon le calendrier scolaire
        de l'Institut JIKAZE.
    </p>

    @if($errors->any())
        <div class="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('periodes_scolaires.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="annee_scolaire_id">Année scolaire</label>

            <select name="annee_scolaire_id" id="annee_scolaire_id" required>
                <option value="">-- Sélectionner une année scolaire --</option>

                @foreach($annees as $annee)
                    <option value="{{ $annee->id }}"
                        {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                        {{ $annee->nom }}
                        {{ $annee->statut ? '(Active)' : '(Inactive)' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="numero">Numéro de la période</label>

            <select name="numero" id="numero" required>
                <option value="">-- Sélectionner --</option>

                @for($i = 1; $i <= 4; $i++)
                    <option value="{{ $i }}"
                        {{ old('numero') == $i ? 'selected' : '' }}>
                        Période {{ $i }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="form-group">
            <label for="semestre">Semestre</label>

            <select name="semestre" id="semestre" required>
                <option value="">-- Sélectionner une période d'abord --</option>
                <option value="1" {{ old('semestre') == '1' ? 'selected' : '' }}>
                    Premier semestre
                </option>
                <option value="2" {{ old('semestre') == '2' ? 'selected' : '' }}>
                    Deuxième semestre
                </option>
            </select>

            <p class="help">
                Le semestre est déterminé automatiquement selon le numéro
                de la période : périodes 1 et 2 au premier semestre,
                périodes 3 et 4 au deuxième semestre.
            </p>
        </div>

        <div class="form-group">
            <label for="nom">Nom de la période</label>

            <input
                type="text"
                name="nom"
                id="nom"
                value="{{ old('nom') }}"
                placeholder="Exemple : Première période"
                maxlength="255"
                required
            >
        </div>

        <div class="form-group">
            <label for="date_debut">Date de début</label>

            <input
                type="date"
                name="date_debut"
                id="date_debut"
                value="{{ old('date_debut') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="date_fin">Date de fin</label>

            <input
                type="date"
                name="date_fin"
                id="date_fin"
                value="{{ old('date_fin') }}"
                required
            >
        </div>

        <div class="buttons">
            <button type="submit" class="btn btn-primary">
                Enregistrer la période
            </button>

            <a href="{{ route('periodes_scolaires.index') }}"
               class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>

<script>
    const numero = document.getElementById('numero');
    const semestre = document.getElementById('semestre');

    function definirSemestre() {
        if (numero.value === '') {
            semestre.value = '';
            return;
        }

        semestre.value = parseInt(numero.value) <= 2 ? '1' : '2';
    }

    numero.addEventListener('change', definirSemestre);

    definirSemestre();
</script>

</body>
</html>
