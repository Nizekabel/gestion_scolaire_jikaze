<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une note - Institut JIKAZE</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        h1 { color: #243b64; }
        .information {
            background: #f0f3f8;
            padding: 15px;
            margin-bottom: 20px;
            line-height: 1.8;
        }
        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }
        button, .retour {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 16px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
        }
        button {
            background: #198754;
            color: white;
        }
        .retour {
            background: #6c757d;
            color: white;
        }
        .erreur {
            color: #b02a37;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Modifier une note</h1>

    <div class="information">
        <strong>Élève :</strong>
        {{ $note->inscription->eleve->nom }}
        {{ $note->inscription->eleve->postnom }}
        {{ $note->inscription->eleve->prenom }}<br>

        <strong>Matricule :</strong>
        {{ $note->inscription->eleve->matricule }}<br>

        <strong>Évaluation :</strong>
        {{ $note->evaluation->titre }}<br>

        <strong>Barème :</strong>
        {{ $note->evaluation->bareme }}
    </div>

    @if ($errors->any())
        <div class="erreur">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('notes.update', $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="note">Note obtenue</label>
        <input
            type="number"
            id="note"
            name="note"
            min="0"
            max="{{ $note->evaluation->bareme }}"
            step="0.01"
            value="{{ old('note', $note->note) }}"
            required
        >

        <label for="observation">Observation</label>
        <textarea
            id="observation"
            name="observation"
            rows="4"
        >{{ old('observation', $note->observation) }}</textarea>

        <button type="submit">Enregistrer la modification</button>

        <a href="{{ route('notes.index') }}" class="retour">
            Annuler
        </a>
    </form>
</div>

</body>
</html>
