<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\User;
use App\Notifications\RoleNotification;
use App\Services\JournalActiviteService;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class NoteController extends Controller
{
    // Afficher les évaluations disponibles pour la saisie des notes
    public function index(Request $request): View
    {
        $isTeacher = $request->user()->hasRole(UserRole::Teacher);
        $query = Evaluation::with([
            'periodeScolaire.anneeScolaire',
            'classe',
            'matiere',
        ]);

        if ($isTeacher) {
            $query->whereExists(function ($affectations): void {
                $affectations->selectRaw('1')
                    ->from('affectations_enseignants')
                    ->whereColumn('affectations_enseignants.classe_id', 'evaluations.classe_id')
                    ->whereColumn('affectations_enseignants.matiere_id', 'evaluations.matiere_id')
                    ->where('affectations_enseignants.user_id', request()->user()->id);
            });
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->input('classe_id'));
        }

        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->input('matiere_id'));
        }

        $evaluations = $query
            ->orderByDesc('date_evaluation')
            ->paginate(15)
            ->withQueryString();
        $classes = Classe::query()
            ->when($isTeacher, fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();
        $matieres = Matiere::query()
            ->when($isTeacher, fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();

        return view('notes.index', compact('evaluations', 'classes', 'matieres'));
    }

    // Afficher les élèves d'une évaluation et les notes déjà enregistrées
    public function create(Request $request)
    {
        if (! $request->filled('evaluation_id')) {
            return redirect()->route('notes.index')
                ->with('error', 'Veuillez sélectionner une évaluation.');
        }

        $evaluation = Evaluation::with([
            'periodeScolaire.anneeScolaire',
            'classe',
            'matiere',
        ])->findOrFail($request->evaluation_id);

        $this->verifierAffectationEnseignant($evaluation);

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

            if (! $evaluation) {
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

                if (! $inscription) {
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

            if (! $auMoinsUneNote) {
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

        $this->verifierAffectationEnseignant($evaluation);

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

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'saisie notes',
            'Notes',
            'Saisie ou mise à jour de notes.',
            ['evaluation_id' => $evaluation->id, 'nombre_notes' => count($donnees['notes'])]
        );

        $eleves = User::query()
            ->where('role', UserRole::Student->value)
            ->whereIn('eleve_id', Inscription::query()
                ->whereIn('id', array_keys($donnees['notes']))
                ->pluck('eleve_id'))
            ->get();

        Notification::send(
            $eleves,
            new RoleNotification(
                'Nouveaux résultats',
                'De nouvelles notes sont disponibles dans votre espace élève.',
                'success',
                route('eleve.notes')
            )
        );

        return redirect()->route('notes.create', [
            'evaluation_id' => $evaluation->id,
        ])->with('success', 'Les notes ont été enregistrées avec succès.');
    }

    // Consulter une note
    public function show(Note $note)
    {
        $this->verifierAffectationEnseignant($note->evaluation);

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
        $this->verifierAffectationEnseignant($note->evaluation);

        $note->load([
            'evaluation',
            'inscription.eleve',
        ]);

        return view('notes.edit', compact('note'));
    }

    // Modifier une note
    public function update(Request $request, Note $note)
    {
        $this->verifierAffectationEnseignant($note->evaluation);

        $request->validate([
            'note' => [
                'required',
                'numeric',
                'min:0',
                'max:'.$note->evaluation->bareme,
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

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'modification note',
            'Notes',
            'Modification d’une note.',
            ['note_id' => $note->id, 'evaluation_id' => $note->evaluation_id]
        );

        return redirect()->route('notes.index')
            ->with('success', 'La note a été modifiée avec succès.');
    }

    // Supprimer une note
    public function destroy(Note $note)
    {
        $this->verifierAffectationEnseignant($note->evaluation);

        $note->delete();

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'suppression note',
            'Notes',
            'Suppression d’une note.',
            ['note_id' => $note->id, 'evaluation_id' => $note->evaluation_id]
        );

        return redirect()->route('notes.index')
            ->with('success', 'La note a été supprimée avec succès.');
    }

    private function verifierAffectationEnseignant(Evaluation $evaluation): void
    {
        abort_unless(
            ! request()->user()->hasRole(UserRole::Teacher)
                || request()->user()->estAffecteA(
                    $evaluation->classe_id,
                    $evaluation->matiere_id
                ),
            404
        );
    }
}
