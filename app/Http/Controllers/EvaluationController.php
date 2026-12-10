<?php

namespace App\Http\Controllers;

use App\Models\AffectationEnseignant;
use App\Models\Classe;
use App\Models\Evaluation;
use App\Models\Matiere;
use App\Models\PeriodeScolaire;
use App\Models\User;
use App\Notifications\RoleNotification;
use App\Services\JournalActiviteService;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;

class EvaluationController extends Controller
{
    // Afficher les évaluations
    public function index(Request $request)
    {
        $query = Evaluation::with([
            'periodeScolaire.anneeScolaire',
            'classe',
            'matiere',
        ]);

        if ($request->user()->hasRole(UserRole::Teacher)) {
            $query->whereExists(function ($affectations): void {
                $affectations->selectRaw('1')
                    ->from('affectations_enseignants')
                    ->whereColumn('affectations_enseignants.classe_id', 'evaluations.classe_id')
                    ->whereColumn('affectations_enseignants.matiere_id', 'evaluations.matiere_id')
                    ->where('affectations_enseignants.user_id', request()->user()->id);
            });
        }

        if ($request->filled('periode_scolaire_id')) {
            $query->where('periode_scolaire_id', $request->periode_scolaire_id);
        }

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $evaluations = $query
            ->orderByDesc('date_evaluation')
            ->paginate(15)
            ->withQueryString();

        $periodes = PeriodeScolaire::with('anneeScolaire')
            ->orderByDesc('date_debut')
            ->get();

        $classes = Classe::query()
            ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();
        $matieres = Matiere::query()
            ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();

        return view('evaluations.index', compact(
            'evaluations',
            'periodes',
            'classes',
            'matieres'
        ));
    }

    // Afficher le formulaire de création
    public function create(Request $request)
    {
        $periodes = PeriodeScolaire::with('anneeScolaire')
            ->where('statut', true)
            ->orderByDesc('date_debut')
            ->get();

        $classes = Classe::where('statut', true)
            ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();

        $matieres = Matiere::where('statut', true)
            ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();

        return view('evaluations.create', compact(
            'periodes',
            'classes',
            'matieres'
        ));
    }

    // Enregistrer une nouvelle évaluation
    public function store(Request $request)
    {
        $donnees = $this->validerEvaluation($request);

        $donnees['statut'] = true;

        $evaluation = Evaluation::create($donnees);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'création évaluation',
            'Évaluations',
            'Création d’une évaluation.',
            ['evaluation_id' => $evaluation->id, 'matiere_id' => $evaluation->matiere_id]
        );

        $enseignants = AffectationEnseignant::query()
            ->where('classe_id', $evaluation->classe_id)
            ->where('matiere_id', $evaluation->matiere_id)
            ->with('enseignant')
            ->get()
            ->pluck('enseignant')
            ->filter()
            ->unique('id');
        $prefets = User::query()
            ->where('role', UserRole::Prefect->value)
            ->where('is_active', true)
            ->get();

        Notification::send(
            $enseignants->concat($prefets)->unique('id'),
            new RoleNotification(
                'Nouvelle évaluation',
                "{$evaluation->titre} a été ajoutée pour votre classe et votre matière.",
                'info',
                route('evaluations.show', $evaluation)
            )
        );

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'L’évaluation a été enregistrée avec succès.');
    }

    // Afficher les détails d'une évaluation
    public function show(Evaluation $evaluation)
    {
        abort_unless(
            ! request()->user()->hasRole(UserRole::Teacher)
                || request()->user()->estAffecteA(
                    $evaluation->classe_id,
                    $evaluation->matiere_id
                ),
            404
        );

        $evaluation->load([
            'periodeScolaire.anneeScolaire',
            'classe',
            'matiere',
        ]);

        return view('evaluations.show', compact('evaluation'));
    }

    // Afficher le formulaire de modification
    public function edit(Evaluation $evaluation)
    {
        $periodes = PeriodeScolaire::with('anneeScolaire')
            ->where('statut', true)
            ->orWhere('id', $evaluation->periode_scolaire_id)
            ->orderByDesc('date_debut')
            ->get();

        $classes = Classe::where('statut', true)
            ->orWhere('id', $evaluation->classe_id)
            ->orderBy('nom')
            ->get();

        $matieres = Matiere::where('statut', true)
            ->orWhere('id', $evaluation->matiere_id)
            ->orderBy('nom')
            ->get();

        return view('evaluations.edit', compact(
            'evaluation',
            'periodes',
            'classes',
            'matieres'
        ));
    }

    // Modifier une évaluation
    public function update(Request $request, Evaluation $evaluation)
    {
        $donnees = $this->validerEvaluation($request);

        $evaluation->update($donnees);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'modification évaluation',
            'Évaluations',
            'Modification d’une évaluation.',
            ['evaluation_id' => $evaluation->id, 'matiere_id' => $evaluation->matiere_id]
        );

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'L’évaluation a été modifiée avec succès.');
    }

    // Désactiver une évaluation
    public function destroy(Evaluation $evaluation)
    {
        $evaluation->update(['statut' => false]);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'désactivation évaluation',
            'Évaluations',
            'Désactivation d’une évaluation.',
            ['evaluation_id' => $evaluation->id]
        );

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'L’évaluation a été désactivée avec succès.');
    }

    // Réactiver une évaluation
    public function activer(Evaluation $evaluation)
    {
        $evaluation->update(['statut' => true]);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'réactivation évaluation',
            'Évaluations',
            'Réactivation d’une évaluation.',
            ['evaluation_id' => $evaluation->id]
        );

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'L’évaluation a été réactivée avec succès.');
    }

    // Valider les informations d'une évaluation
    private function validerEvaluation(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'periode_scolaire_id' => [
                'required',
                'exists:periode_scolaires,id',
            ],
            'classe_id' => [
                'required',
                'exists:classes,id',
            ],
            'matiere_id' => [
                'required',
                'exists:matieres,id',
            ],
            'titre' => [
                'required',
                'string',
                'max:255',
            ],
            'type' => [
                'required',
                'string',
                'max:100',
            ],
            'date_evaluation' => [
                'required',
                'date',
            ],
            'bareme' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'coefficient' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ]);

        $validator->after(function ($validator) use ($request) {

            if (
                $validator->errors()->has('periode_scolaire_id')
                || $validator->errors()->has('classe_id')
                || $validator->errors()->has('matiere_id')
            ) {
                return;
            }

            $periode = PeriodeScolaire::find($request->periode_scolaire_id);
            $classe = Classe::find($request->classe_id);
            $matiere = Matiere::find($request->matiere_id);

            if (! $periode || ! $classe || ! $matiere) {
                return;
            }

            // Vérifier que la date appartient à la période scolaire
            if (
                $request->filled('date_evaluation')
                && ! $validator->errors()->has('date_evaluation')
            ) {
                if (
                    $request->date_evaluation < $periode->date_debut->format('Y-m-d')
                    || $request->date_evaluation > $periode->date_fin->format('Y-m-d')
                ) {
                    $validator->errors()->add(
                        'date_evaluation',
                        'La date de l’évaluation doit être comprise dans les limites de la période scolaire sélectionnée.'
                    );
                }
            }

            // Vérifier que la matière est enseignée dans le niveau ou l'option de la classe
            $matiereAutorisee = $matiere->niveaux()
                ->where('niveaux.id', $classe->niveau_id)
                ->exists();

            if ($classe->option_id) {
                $matiereAutorisee = $matiereAutorisee
                    || $matiere->options()
                        ->where('options.id', $classe->option_id)
                        ->exists();
            }

            if (! $matiereAutorisee) {
                $validator->errors()->add(
                    'matiere_id',
                    'Cette matière n’est pas affectée au niveau ou à l’option de la classe sélectionnée.'
                );
            }

            if (
                $request->user()->hasRole(UserRole::Teacher)
                && ! $request->user()->estAffecteA($classe->id, $matiere->id)
            ) {
                $validator->errors()->add(
                    'matiere_id',
                    'Vous n’êtes pas affecté à cette classe et à cette matière.'
                );
            }
        });

        return $validator->validate();
    }
}
