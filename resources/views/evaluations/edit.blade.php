<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une évaluation - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 { color: #243b53; }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            padding: 11px 16px;
            margin-top: 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            background: #2874a6;
            cursor: pointer;
        }

        a { background: #626567; }

        .erreurs {
            background: #fce4e4;
            color: #922b21;
            padding: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Modifier une évaluation</h1>

    @if ($errors->any())
        <div class="erreurs">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('evaluations.update', $evaluation) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="periode_scolaire_id">Période scolaire</label>
        <select name="periode_scolaire_id" id="periode_scolaire_id" required>
            <option value="">Sélectionner une période</option>
            @foreach ($periodes as $periode)
                <option
                    value="{{ $periode->id }}"
                    data-debut="{{ $periode->date_debut->format('Y-m-d') }}"
                    data-fin="{{ $periode->date_fin->format('Y-m-d') }}"
                    {{ old('periode_scolaire_id', $evaluation->periode_scolaire_id) == $periode->id ? 'selected' : '' }}
                >
                    {{ $periode->nom }} - {{ $periode->anneeScolaire->nom }}
                </option>
            @endforeach
        </select>

        <label for="classe_id">Classe</label>
        <select name="classe_id" id="classe_id" required>
            <option value="">Sélectionner une classe</option>
            @foreach ($classes as $classe)
                <option value="{{ $classe->id }}"
                    {{ old('classe_id', $evaluation->classe_id) == $classe->id ? 'selected' : '' }}>
                    {{ $classe->nom }}
                </option>
            @endforeach
        </select>

        <label for="matiere_id">Matière</label>
        <select name="matiere_id" id="matiere_id" required>
            <option value="">Sélectionner une matière</option>
            @foreach ($matieres as $matiere)
                <option value="{{ $matiere->id }}"
                    {{ old('matiere_id', $evaluation->matiere_id) == $matiere->id ? 'selected' : '' }}>
                    {{ $matiere->nom }}
                </option>
            @endforeach
        </select>

        <label for="titre">Titre de l'évaluation</label>
        <input type="text" name="titre" id="titre"
            value="{{ old('titre', $evaluation->titre) }}" required>

        <label for="type">Type d'évaluation</label>
        <select name="type" id="type" required>
            @foreach (['Interrogation', 'Devoir', 'Examen', 'Autre'] as $type)
                <option value="{{ $type }}"
                    {{ old('type', $evaluation->type) == $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>

        <label for="date_evaluation">Date de l'évaluation</label>
        <input type="date" name="date_evaluation" id="date_evaluation"
            value="{{ old('date_evaluation', $evaluation->date_evaluation->format('Y-m-d')) }}"
            required>

        <label for="bareme">Barème (points)</label>
        <input type="number" name="bareme" id="bareme" min="0.01"
            step="0.01" value="{{ old('bareme', $evaluation->bareme) }}" required>

        <label for="coefficient">Coefficient</label>
        <input type="number" name="coefficient" id="coefficient" min="0.01"
            step="0.01" value="{{ old('coefficient', $evaluation->coefficient) }}" required>

        <button type="submit">Enregistrer les modifications</button>
        <a href="{{ route('evaluations.index') }}">Annuler</a>
    </form>

</div>

<script>
    const periodeSelect = document.getElementById('periode_scolaire_id');
    const dateInput = document.getElementById('date_evaluation');

    function actualiserLimitesDate() {
        const option = periodeSelect.options[periodeSelect.selectedIndex];

        if (option && option.dataset.debut && option.dataset.fin) {
            dateInput.min = option.dataset.debut;
            dateInput.max = option.dataset.fin;
        }
    }

    periodeSelect.addEventListener('change', actualiserLimitesDate);
    actualiserLimitesDate();
</script>

</body>
</html>
