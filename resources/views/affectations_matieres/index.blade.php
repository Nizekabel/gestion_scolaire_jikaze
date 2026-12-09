<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affectation des matières - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #263238;
        }

        .conteneur {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1, h2, h3 {
            color: #17365d;
        }

        h1 {
            margin-top: 0;
        }

        .sous-titre {
            color: #666;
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

        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: white;
        }

        .liste-matieres {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }

        .matiere {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-weight: normal;
        }

        .matiere input {
            width: 17px;
            height: 17px;
        }

        .bouton {
            display: inline-block;
            padding: 12px 20px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        .bouton:hover {
            background: #254f80;
        }

        .retour {
            margin-left: 10px;
            color: #17365d;
            text-decoration: none;
        }

        .succes {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .erreur {
            color: #b02a37;
            margin-bottom: 15px;
        }

        .note {
            background: #eef4fb;
            padding: 13px;
            border-left: 4px solid #17365d;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .section-affectations {
            margin-top: 40px;
            border-top: 2px solid #e5e7eb;
            padding-top: 25px;
        }

        .bloc-affectation {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 18px;
            margin-bottom: 18px;
            background: #fff;
        }

        .bloc-affectation h3 {
            margin-top: 0;
        }

        .liste-enregistree {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .element-enregistre {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .element-enregistre:last-child {
            border-bottom: none;
        }

        .bouton-supprimer {
            background: #b02a37;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        .bouton-supprimer:hover {
            background: #842029;
        }

        .vide {
            color: #777;
            font-style: italic;
        }

        .sous-section {
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .conteneur {
                padding: 18px;
            }

            .element-enregistre {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="conteneur">

    <h1>Affectation des matières</h1>

    <p class="sous-titre">
        INSTITUT JIKAZE – Kiwanja
    </p>

    @if(session('success'))
        <div class="succes">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="erreur">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="note">
        Sélectionnez un niveau pour affecter les matières communes à ce niveau,
        ou une option pour affecter les matières spécifiques à cette option.
        Les affectations déjà enregistrées seront conservées.
    </div>

    {{-- FORMULAIRE D'AFFECTATION --}}
    <h2>Nouvelle affectation</h2>

    <form action="{{ route('affectations_matieres.store') }}" method="POST">
        @csrf

        <div class="champ">
            <label for="type_affectation">Type d'affectation *</label>

            <select name="type_affectation" id="type_affectation" required>
                <option value="">-- Choisir le type --</option>

                <option value="niveau" {{ old('type_affectation') == 'niveau' ? 'selected' : '' }}>
                    Matières communes à un niveau
                </option>

                <option value="option" {{ old('type_affectation') == 'option' ? 'selected' : '' }}>
                    Matières spécifiques à une option
                </option>
            </select>
        </div>

        <div class="champ" id="champ-niveau" style="display:none;">
            <label for="niveau_id">Degré / Niveau *</label>

            <select name="niveau_id" id="niveau_id">
                <option value="">-- Choisir le niveau --</option>

                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}"
                        {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ" id="champ-option" style="display:none;">
            <label for="option_id">Option *</label>

            <select name="option_id" id="option_id">
                <option value="">-- Choisir l'option --</option>

                @foreach($options as $option)
                    <option value="{{ $option->id }}"
                        {{ old('option_id') == $option->id ? 'selected' : '' }}>
                        {{ $option->nom }}
                        @if($option->section)
                            ({{ $option->section->nom }})
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label>Choisir les matières à affecter *</label>

            <div class="liste-matieres">
                @foreach($matieres as $matiere)
                    <label class="matiere">
                        <input
                            type="checkbox"
                            name="matiere_ids[]"
                            value="{{ $matiere->id }}"
                            {{ in_array($matiere->id, old('matiere_ids', [])) ? 'checked' : '' }}
                        >

                        <span>
                            <strong>{{ $matiere->code }}</strong>
                            - {{ $matiere->nom }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="bouton">
            Enregistrer les affectations
        </button>

        <a href="{{ route('matieres.index') }}" class="retour">
            Retour aux matières
        </a>
    </form>

    {{-- AFFICHAGE DES AFFECTATIONS EXISTANTES --}}
    <div class="section-affectations">

        <h2>Affectations déjà enregistrées</h2>

        {{-- AFFECTATIONS PAR NIVEAU --}}
        <div class="sous-section">
            <h2>Matières communes par niveau</h2>

            @foreach($niveaux as $niveau)
                <div class="bloc-affectation">

                    <h3>{{ $niveau->nom }}</h3>

                    @if($niveau->matieres->isEmpty())
                        <p class="vide">
                            Aucune matière affectée à ce niveau.
                        </p>
                    @else
                        <ul class="liste-enregistree">
                            @foreach($niveau->matieres as $matiere)
                                <li class="element-enregistre">

                                    <span>
                                        <strong>{{ $matiere->code }}</strong>
                                        - {{ $matiere->nom }}
                                    </span>

                                    <form
                                        action="{{ route('affectations_matieres.destroy', [
                                            'type' => 'niveau',
                                            'parent' => $niveau->id,
                                            'matiere' => $matiere->id
                                        ]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette affectation ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="bouton-supprimer">
                                            Supprimer
                                        </button>
                                    </form>

                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>
            @endforeach
        </div>

        {{-- AFFECTATIONS PAR OPTION --}}
        <div class="sous-section">
            <h2>Matières spécifiques par option</h2>

            @foreach($options as $option)
                <div class="bloc-affectation">

                    <h3>
                        {{ $option->nom }}

                        @if($option->section)
                            <small>({{ $option->section->nom }})</small>
                        @endif
                    </h3>

                    @if($option->matieres->isEmpty())
                        <p class="vide">
                            Aucune matière affectée à cette option.
                        </p>
                    @else
                        <ul class="liste-enregistree">
                            @foreach($option->matieres as $matiere)
                                <li class="element-enregistre">

                                    <span>
                                        <strong>{{ $matiere->code }}</strong>
                                        - {{ $matiere->nom }}
                                    </span>

                                    <form
                                        action="{{ route('affectations_matieres.destroy', [
                                            'type' => 'option',
                                            'parent' => $option->id,
                                            'matiere' => $matiere->id
                                        ]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette affectation ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="bouton-supprimer">
                                            Supprimer
                                        </button>
                                    </form>

                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>
            @endforeach
        </div>

    </div>

</div>

<script>
    const typeAffectation = document.getElementById('type_affectation');
    const champNiveau = document.getElementById('champ-niveau');
    const champOption = document.getElementById('champ-option');
    const niveauSelect = document.getElementById('niveau_id');
    const optionSelect = document.getElementById('option_id');

    function afficherChamps() {
        const type = typeAffectation.value;

        champNiveau.style.display = type === 'niveau' ? 'block' : 'none';
        champOption.style.display = type === 'option' ? 'block' : 'none';

        niveauSelect.required = type === 'niveau';
        optionSelect.required = type === 'option';
    }

    typeAffectation.addEventListener('change', afficherChamps);

    afficherChamps();
</script>

</body>
</html>
