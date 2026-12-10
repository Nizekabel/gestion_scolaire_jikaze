<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\User;
use App\UserRole;
use Illuminate\View\View;

class PrefectDashboardController extends Controller
{
    public function index(): View
    {
        $anneeActive = AnneeScolaire::query()
            ->where('statut', true)
            ->first();

        $inscriptions = $anneeActive
            ? Inscription::query()
                ->with(['eleve', 'classe.niveau', 'classe.option'])
                ->where('annee_scolaire_id', $anneeActive->id)
                ->where('statut', 'active')
                ->get()
            : collect();

        $classes = Classe::query()
            ->with(['niveau', 'option'])
            ->withCount([
                'inscriptions as inscriptions_actives_count' => fn ($query) => $query
                    ->when($anneeActive, fn ($query) => $query
                        ->where('annee_scolaire_id', $anneeActive->id))
                    ->where('statut', 'active'),
            ])
            ->where('statut', true)
            ->orderBy('nom')
            ->get();

        $evaluations = $anneeActive
            ? Evaluation::query()
                ->with(['classe', 'matiere', 'periodeScolaire'])
                ->where('statut', true)
                ->whereHas('periodeScolaire', fn ($query) => $query
                    ->where('annee_scolaire_id', $anneeActive->id))
                ->get()
            : collect();

        $notesParEvaluation = $evaluations->isEmpty()
            ? collect()
            : Note::query()
                ->whereIn('evaluation_id', $evaluations->modelKeys())
                ->whereIn('inscription_id', $inscriptions->modelKeys())
                ->selectRaw('evaluation_id, COUNT(*) as total')
                ->groupBy('evaluation_id')
                ->get()
                ->keyBy('evaluation_id');

        $inscriptionsParClasse = $inscriptions->groupBy('classe_id');
        $evaluationsParClasse = $evaluations->groupBy('classe_id');
        $notesParInscription = $evaluations->isEmpty()
            ? collect()
            : Note::query()
                ->whereIn('evaluation_id', $evaluations->modelKeys())
                ->whereIn('inscription_id', $inscriptions->modelKeys())
                ->selectRaw('inscription_id, COUNT(*) as total')
                ->groupBy('inscription_id')
                ->get()
                ->keyBy('inscription_id');

        $resultatsDefinitifs = 0;
        $resultatsProvisoires = 0;

        foreach ($inscriptions as $inscription) {
            $nombreEvaluations = $evaluationsParClasse
                ->get($inscription->classe_id, collect())
                ->count();
            $nombreNotes = (int) ($notesParInscription->get($inscription->id)?->total ?? 0);

            if ($nombreEvaluations > 0 && $nombreNotes >= $nombreEvaluations) {
                $resultatsDefinitifs++;
            } else {
                $resultatsProvisoires++;
            }
        }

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

        $progressionNotes = $attendus > 0
            ? round(($saisis / $attendus) * 100, 1)
            : 0.0;

        $alertes = collect();

        if ($anneeActive === null) {
            $alertes->push([
                'niveau' => 'warning',
                'message' => 'Aucune année scolaire n’est active.',
            ]);
        }

        if ($evaluationsEnAttente > 0) {
            $alertes->push([
                'niveau' => 'warning',
                'message' => "{$evaluationsEnAttente} évaluation(s) attendent encore des notes.",
            ]);
        }

        if ($resultatsProvisoires > 0) {
            $alertes->push([
                'niveau' => 'info',
                'message' => "{$resultatsProvisoires} résultat(s) restent provisoires.",
            ]);
        }

        return view('prefect.dashboard', [
            'anneeActive' => $anneeActive,
            'elevesInscrits' => $inscriptions->count(),
            'classes' => $classes->count(),
            'enseignants' => User::query()
                ->where('role', UserRole::Teacher->value)
                ->where('is_active', true)
                ->count(),
            'effectifsParClasse' => $classes,
            'progressionNotes' => $progressionNotes,
            'saisis' => $saisis,
            'attendus' => $attendus,
            'evaluationsEnAttente' => $evaluationsEnAttente,
            'bulletinsDisponibles' => $inscriptions->count(),
            'resultatsDefinitifs' => $resultatsDefinitifs,
            'resultatsProvisoires' => $resultatsProvisoires,
            'alertes' => $alertes,
        ]);
    }
}
