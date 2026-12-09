<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Evaluation;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NoteController extends Controller
{
    // Afficher les évaluations disponibles pour la saisie des notes
    public function index()
    {
        $evaluations = Evaluation::with([
            'periodeScolaire.anneeScolaire',
            'classe',
            'matiere',
        ])
            ->orderByDesc('date_evaluation')
            ->paginate(15);

        return view('notes.index', compact('evaluations'));
    }

    // Afficher les élèves d'une évaluation et les notes déjà enregistrées
    public function create(Request $request)
    {
        if (!$request->filled('evaluation_id')) {
            return redirect()->route('notes.index')
                ->with('error', 'Veuillez sélectionner une évaluation.');
        }

        $evaluation = Evaluation::with([
            'periodeScolaire.anneeScolaire',
            'classe',
            'matiere',
        ])->findOrFail($request->evaluation_id);

        $inscriptions = Inscription::with('eleve')
            ->where('classe_id', $evaluation->classe_id)
            ->where(
                'annee_scolaire_id',
                $evaluation->periodeScolaire->annee_scolaire_id
            )
            ->where('statut', 'active')
            ->orderBy('id')
            ->get();

        // Récupérer les notes avec leurs identifiants.
        $notesExistantes = $evaluation->notes()
            ->get()
            ->keyBy('inscription_id');

        return view('notes.create', compact(
            'evaluation',
            'inscriptions',
            'notesExistantes'
        ));
    }

    // Enregistrer les notes de plusieurs élèves
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'evaluation_id' => [
                'required',
                'exists:evaluations,id',
            ],
            'notes' => [
                'required',
                'array',
                'min:1',
            ],
            'notes.*' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($validator->errors()->any()) {
                return;
            }

            $evaluation = Evaluation::with('periodeScolaire')
                ->find($request->evaluation_id);

            if (!$evaluation) {
                return;
            }

            $auMoinsUneNote = false;

            foreach ($request->notes as $inscriptionId => $valeur) {

                if ($valeur === null || $valeur === '') {
                    continue;
                }

                $auMoinsUneNote = true;

                $inscription = Inscription::where('id', $inscriptionId)
                    ->where('classe_id', $evaluation->classe_id)
                    ->where(
                        'annee_scolaire_id',
                        $evaluation->periodeScolaire->annee_scolaire_id
                    )
                    ->where('statut', 'active')
                    ->first();

                if (!$inscription) {
                    $validator->errors()->add(
                        "notes.$inscriptionId",
                        "Cette inscription ne correspond pas à une inscription active de la classe et de l'année scolaire de l'évaluation."
                    );

                    continue;
                }

                if ((float) $valeur > (float) $evaluation->bareme) {
                    $validator->errors()->add(
                        "notes.$inscriptionId",
                        "La note ne peut pas dépasser le barème de l'évaluation."
                    );
                }
            }

            if (!$auMoinsUneNote) {
                $validator->errors()->add(
                    'notes',
                    'Veuillez saisir au moins une note.'
                );
            }
        });

        $donnees = $validator->validate();

        $evaluation = Evaluation::findOrFail(
            $donnees['evaluation_id']
        );

        foreach ($donnees['notes'] as $inscriptionId => $valeur) {

            if ($valeur === null || $valeur === '') {
                continue;
            }

            Note::updateOrCreate(
                [
                    'evaluation_id' => $evaluation->id,
                    'inscription_id' => $inscriptionId,
                ],
                [
                    'note' => $valeur,
                ]
            );
        }

        return redirect()->route('notes.create', [
            'evaluation_id' => $evaluation->id,
        ])->with('success', 'Les notes ont été enregistrées avec succès.');
    }

    // Consulter une note
    public function show(Note $note)
    {
        $note->load([
            'evaluation.periodeScolaire.anneeScolaire',
            'evaluation.classe',
            'evaluation.matiere',
            'inscription.eleve',
        ]);

        return view('notes.show', compact('note'));
    }

    // Afficher le formulaire de modification d'une note
    public function edit(Note $note)
    {
        $note->load([
            'evaluation',
            'inscription.eleve',
        ]);

        return view('notes.edit', compact('note'));
    }

    // Modifier une note
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'note' => [
                'required',
                'numeric',
                'min:0',
                'max:' . $note->evaluation->bareme,
            ],
            'observation' => [
                'nullable',
                'string',
            ],
        ]);

        $note->update($request->only([
            'note',
            'observation',
        ]));

        return redirect()->route('notes.index')
            ->with('success', 'La note a été modifiée avec succès.');
    }

    // Supprimer une note
    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'La note a été supprimée avec succès.');
    }
}
