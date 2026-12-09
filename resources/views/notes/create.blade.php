<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie des notes - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1, h2 { color: #243b53; }

        .informations {
            background: #eef5fb;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2874a6;
            color: white;
        }

        tr:nth-child(even) { background: #f4f6f9; }

        input[type="number"] {
            width: 85px;
            padding: 8px;
            border: 1px solid #bbb;
            border-radius: 4px;
        }

        button, .retour, .action-note {
            display: inline-block;
            padding: 9px 12px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            margin-top: 8px;
        }

        button { background: #239b56; }

        .bouton-imprimer { background: #2874a6; }

        .retour { background: #566573; }

        .modifier { background: #2874a6; }

        .supprimer { background: #dc3545; }

        .erreur {
            color: #922b21;
            background: #fce4e4;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .message {
            color: #196f3d;
            background: #d5f5e3;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .statut {
            color: #196f3d;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .entete-impression,
        .signatures {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            body {
                background: white;
                margin: 0;
                padding: 0;
                font-size: 11px;
            }

            .container {
                max-width: none;
                margin: 0;
                padding: 0;
                border-radius: 0;
            }

            .entete-impression {
                display: block;
                text-align: center;
                margin-bottom: 20px;
            }

            .entete-impression h1 {
                color: black;
                margin-bottom: 5px;
            }

            .entete-impression p { margin: 4px 0; }

            h1, h2 { color: black; }

            .informations {
                background: white;
                border: 1px solid black;
                border-radius: 0;
                padding: 10px;
            }

            table { margin-top: 15px; }

            th, td {
                border: 1px solid black;
                padding: 8px;
                color: black;
            }

            th {
                background: #e5e5e5 !important;
                color: black !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            tr:nth-child(even) { background: white; }

            input[type="number"] { display: none; }

            .statut, .colonne-actions { display: none !important; }

            .note-impression {
                display: inline-block;
                min-width: 65px;
                min-height: 18px;
            }

            .actions-impression,
            .retour,
            .message,
            .erreur,
            form button,
            .titre-saisie {
                display: none !important;
            }

            .signatures {
                display: flex;
                justify-content: space-between;
                margin-top: 60px;
                gap: 30px;
            }

            .signature {
                width: 45%;
                text-align: center;
            }

            .signature p { margin-bottom: 55px; }
        }

        .note-impression { display: none; }
    </style>
</head>
<body>

<div class="container">

    <div class="entete-impression">
        <h1>INSTITUT JIKAZE</h1>
        <p>Établissement scolaire</p>
        <p><strong>LISTE DE SAISIE DES NOTES</strong></p>
    </div>

    <h1 class="titre-saisie">Saisie des notes des élèves</h1>

    <div class="informations">
        <strong>Évaluation :</strong> {{ $evaluation->titre }}<br>
        <strong>Classe :</strong> {{ $evaluation->classe->nom }}<br>
        <strong>Matière :</strong> {{ $evaluation->matiere->nom }}<br>
        <strong>Période :</strong> {{ $evaluation->periodeScolaire->nom }}<br>
        <strong>Année scolaire :</strong>
        {{ $evaluation->periodeScolaire->anneeScolaire->nom }}<br>
        <strong>Date :</strong>
        {{ $evaluation->date_evaluation->format('d/m/Y') }}<br>
        <strong>Barème :</strong> {{ $evaluation->bareme }} points
    </div>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="erreur">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>Liste des élèves</h2>

    @if ($inscriptions->isEmpty())

        <p>Aucun élève inscrit dans cette classe pour cette année scolaire.</p>

    @else

        {{-- Formulaire principal d'enregistrement des notes --}}
        <form action="{{ route('notes.store') }}" method="POST">
            @csrf

            <input
                type="hidden"
                name="evaluation_id"
                value="{{ $evaluation->id }}"
            >

            <table>
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Postnom</th>
                        <th>Prénom</th>
                        <th>Note / {{ $evaluation->bareme }}</th>
                        <th class="colonne-actions">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($inscriptions as $inscription)
                        @php
                            $noteExistante = $notesExistantes[$inscription->id] ?? null;
                        @endphp

                        <tr>
                            <td>{{ $inscription->eleve->matricule }}</td>
                            <td>{{ $inscription->eleve->nom }}</td>
                            <td>{{ $inscription->eleve->postnom }}</td>
                            <td>{{ $inscription->eleve->prenom }}</td>

                            <td>
                                <input
                                    type="number"
                                    name="notes[{{ $inscription->id }}]"
                                    min="0"
                                    max="{{ $evaluation->bareme }}"
                                    step="0.01"
                                    value="{{ old('notes.' . $inscription->id, $noteExistante->note ?? '') }}"
                                    placeholder="Note"
                                >

                                <span class="note-impression">
                                    {{ $noteExistante->note ?? '' }}
                                </span>

                                @if ($noteExistante)
                                    <div class="statut">Note enregistrée</div>
                                @endif
                            </td>

                            <td class="colonne-actions">
                                @if ($noteExistante)
                                    <a
                                        href="{{ route('notes.edit', $noteExistante->id) }}"
                                        class="action-note modifier"
                                    >
                                        Modifier
                                    </a>

                                    <button
                                        type="submit"
                                        form="suppression-note-{{ $noteExistante->id }}"
                                        class="supprimer"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cette note ? Cette action est irréversible.');"
                                    >
                                        Supprimer
                                    </button>
                                @else
                                    <span>Pas encore de note</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="actions-impression">
                <button type="submit">Enregistrer les notes</button>

                <button
                    type="button"
                    class="bouton-imprimer"
                    onclick="window.print()"
                >
                    Imprimer la liste
                </button>
            </div>
        </form>

        {{-- Formulaires de suppression indépendants --}}
        @foreach ($inscriptions as $inscription)
            @php
                $noteExistante = $notesExistantes[$inscription->id] ?? null;
            @endphp

            @if ($noteExistante)
                <form
                    id="suppression-note-{{ $noteExistante->id }}"
                    action="{{ route('notes.destroy', $noteExistante->id) }}"
                    method="POST"
                    style="display: none;"
                >
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        @endforeach

        <div class="signatures">
            <div class="signature">
                <p>Signature de l'enseignant</p>
                __________________________
            </div>

            <div class="signature">
                <p>Visa de la direction</p>
                __________________________
            </div>
        </div>

    @endif

    <br>

    <a href="{{ route('notes.index') }}" class="retour">
        Retour aux évaluations
    </a>

</div>

</body>
</html>
