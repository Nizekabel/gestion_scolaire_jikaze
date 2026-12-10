<?php

namespace App\Http\Controllers;

use App\Models\AffectationEnseignant;
use App\Models\AnneeScolaire;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Note;
use Illuminate\View\View;

class TeacherPortalController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $affectations = AffectationEnseignant::query()
            ->with(['classe.niveau', 'classe.option', 'matiere'])
            ->where('user_id', $user->id)
            ->orderBy('classe_id')
            ->orderBy('matiere_id')
            ->get();
        $anneeActive = AnneeScolaire::query()
            ->where('statut', true)
            ->first();
        $classeIds = $affectations->pluck('classe_id')->unique()->values();
        $matiereIds = $affectations->pluck('matiere_id')->unique()->values();
        $inscriptions = $anneeActive && $classeIds->isNotEmpty()
            ? Inscription::query()
                ->with('eleve')
                ->where('annee_scolaire_id', $anneeActive->id)
                ->whereIn('classe_id', $classeIds)
                ->where('statut', 'active')
                ->get()
            : collect();
        $evaluations = $anneeActive && $classeIds->isNotEmpty() && $matiereIds->isNotEmpty()
            ? Evaluation::query()
                ->with(['classe', 'matiere', 'periodeScolaire'])
                ->where('statut', true)
                ->whereIn('classe_id', $classeIds)
                ->whereIn('matiere_id', $matiereIds)
                ->whereHas('periodeScolaire', fn ($periodes) => $periodes
                    ->where('annee_scolaire_id', $anneeActive->id))
                ->whereHas('classe.affectationsEnseignants', fn ($affectationsQuery) => $affectationsQuery
                    ->where('user_id', $user->id))
                ->get()
                ->filter(fn (Evaluation $evaluation): bool => $user->estAffecteA(
                    $evaluation->classe_id,
                    $evaluation->matiere_id
                ))
                ->values()
            : collect();
        $inscriptionsParClasse = $inscriptions->groupBy('classe_id');
        $notesParEvaluation = $evaluations->isEmpty()
            ? collect()
            : Note::query()
                ->whereIn('evaluation_id', $evaluations->modelKeys())
                ->whereIn('inscription_id', $inscriptions->modelKeys())
                ->selectRaw('evaluation_id, COUNT(*) as total')
                ->groupBy('evaluation_id')
                ->get()
                ->keyBy('evaluation_id');

        $attendus = 0;
        $saisis = 0;
        $evaluationsEnAttente = 0;

        foreach ($evaluations as $evaluation) {
            $effectif = $inscriptionsParClasse
                ->get($evaluation->classe_id, collect())
                ->count();
            $nombreNotes = (int) ($notesParEvaluation->get($evaluation->id)?->total ?? 0);

            $attendus += $effectif;
            $saisis += min($nombreNotes, $effectif);

            if ($nombreNotes < $effectif) {
                $evaluationsEnAttente++;
            }
        }

        $progression = $attendus > 0
            ? round(($saisis / $attendus) * 100, 1)
            : 0.0;
        $dernieresSaisies = Note::query()
            ->with(['evaluation.classe', 'evaluation.matiere', 'inscription.eleve'])
            ->whereHas('evaluation', function ($evaluationsQuery) use ($user, $classeIds, $matiereIds): void {
                $evaluationsQuery
                    ->whereIn('classe_id', $classeIds)
                    ->whereIn('matiere_id', $matiereIds)
                    ->whereHas('classe.affectationsEnseignants', fn ($affectations) => $affectations
                        ->where('user_id', $user->id));
            })
            ->latest('updated_at')
            ->limit(8)
            ->get();

        return view('teacher.dashboard', [
            'affectations' => $affectations,
            'anneeActive' => $anneeActive,
            'classesCount' => $affectations->pluck('classe_id')->unique()->count(),
            'matieresCount' => $affectations->pluck('matiere_id')->unique()->count(),
            'elevesCount' => $inscriptions->pluck('eleve_id')->unique()->count(),
            'evaluationsProgrammees' => $evaluations->count(),
            'evaluationsEnAttente' => $evaluationsEnAttente,
            'progression' => $progression,
            'saisis' => $saisis,
            'attendus' => $attendus,
            'dernieresSaisies' => $dernieresSaisies,
            'notifications' => $user->unreadNotifications()->latest()->limit(5)->get(),
        ]);
    }
}
