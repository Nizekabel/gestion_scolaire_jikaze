<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une évaluation - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .conteneur {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #243b53;
            margin-top: 0;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .groupe {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .aide {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .boutons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .bouton {
            display: inline-block;
            padding: 11px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .secondaire {
            background: #64748b;
        }

        .erreurs {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .conteneur {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>Ajouter une évaluation</h1>

    <p class="description">
        Renseignez les informations de l'évaluation à organiser.
    </p>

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

    @if ($periodes->isEmpty())
        <div class="erreurs">
            Aucune période scolaire active n'est disponible.
            Veuillez d'abord configurer une période scolaire.
        </div>
    @else

        <form action="{{ route('evaluations.store') }}" method="POST">
            @csrf

            <div class="groupe">
                <label for="periode_scolaire_id">Période scolaire *</label>

                <select name="periode_scolaire_id" id="periode_scolaire_id" required>
                    <option value="">-- Choisir une période --</option>

                    @foreach ($periodes as $periode)
                        <option value="{{ $periode->id }}"
                            data-debut="{{ $periode->date_debut->format('Y-m-d') }}"
                            data-fin="{{ $periode->date_fin->format('Y-m-d') }}"
                            {{ old('periode_scolaire_id') == $periode->id ? 'selected' : '' }}>
                            {{ $periode->nom }} -
                            {{ $periode->anneeScolaire->nom }}
                        </option>
                    @endforeach
                </select>

                <p class="aide" id="limites-periode">
                    Sélectionnez une période pour afficher ses dates.
                </p>
            </div>

            <div class="groupe">
                <label for="classe_id">Classe *</label>

                <select name="classe_id" id="classe_id" required>
                    <option value="">-- Choisir une classe --</option>

                    @foreach ($classes as $classe)
                        <option value="{{ $classe->id }}"
                            {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="groupe">
                <label for="matiere_id">Matière *</label>

                <select name="matiere_id" id="matiere_id" required>
                    <option value="">-- Choisir une matière --</option>

                    @foreach ($matieres as $matiere)
                        <option value="{{ $matiere->id }}"
                            {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                            {{ $matiere->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="groupe">
                <label for="titre">Titre de l'évaluation *</label>

                <input
                    type="text"
                    name="titre"
                    id="titre"
                    value="{{ old('titre') }}"
                    placeholder="Ex. : Interrogation sur les fractions"
                    maxlength="255"
                    required
                >
            </div>

            <div class="groupe">
                <label for="type">Type d'évaluation *</label>

                <select name="type" id="type" required>
                    <option value="">-- Choisir le type --</option>
                    <option value="Interrogation" {{ old('type') == 'Interrogation' ? 'selected' : '' }}>
                        Interrogation
                    </option>
                    <option value="Devoir" {{ old('type') == 'Devoir' ? 'selected' : '' }}>
                        Devoir
                    </option>
                    <option value="Examen" {{ old('type') == 'Examen' ? 'selected' : '' }}>
                        Examen
                    </option>
                    <option value="Autre" {{ old('type') == 'Autre' ? 'selected' : '' }}>
                        Autre
                    </option>
                </select>
            </div>

            <div class="groupe">
                <label for="date_evaluation">Date de l'évaluation *</label>

                <input
                    type="date"
                    name="date_evaluation"
                    id="date_evaluation"
                    value="{{ old('date_evaluation') }}"
                    required
                >

                <p class="aide">
                    La date doit se trouver dans les limites de la période choisie.
                </p>
            </div>

            <div class="groupe">
                <label for="bareme">Barème *</label>

                <input
                    type="number"
                    name="bareme"
                    id="bareme"
                    value="{{ old('bareme', '20') }}"
                    min="0.01"
                    step="0.01"
                    required
                >

                <p class="aide">
                    Exemple : 20 pour une évaluation notée sur 20.
                </p>
            </div>

            <div class="groupe">
                <label for="coefficient">Coefficient *</label>

                <input
                    type="number"
                    name="coefficient"
                    id="coefficient"
                    value="{{ old('coefficient', '1') }}"
                    min="0.01"
                    step="0.01"
                    required
                >

                <p class="aide">
                    Le coefficient détermine le poids de l'évaluation dans le calcul des résultats.
                </p>
            </div>

            <div class="boutons">
                <button type="submit" class="bouton">
                    Enregistrer l'évaluation
                </button>

                <a href="{{ route('evaluations.index') }}" class="bouton secondaire">
                    Annuler
                </a>
            </div>

        </form>

    @endif

</div>

<script>
    const periode = document.getElementById('periode_scolaire_id');
    const dateEvaluation = document.getElementById('date_evaluation');
    const limites = document.getElementById('limites-periode');

    function actualiserLimites() {
        const option = periode.options[periode.selectedIndex];

        if (!option || !option.dataset.debut) {
            dateEvaluation.removeAttribute('min');
            dateEvaluation.removeAttribute('max');
            limites.textContent = 'Sélectionnez une période pour afficher ses dates.';
            return;
        }

        const debut = option.dataset.debut;
        const fin = option.dataset.fin;

        dateEvaluation.min = debut;
        dateEvaluation.max = fin;

        limites.textContent =
            'Dates autorisées : du ' + debut + ' au ' + fin + '.';
    }

    periode.addEventListener('change', actualiserLimites);

    actualiserLimites();
</script>

</body>
</html>
