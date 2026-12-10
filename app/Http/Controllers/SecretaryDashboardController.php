<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use Illuminate\View\View;

class SecretaryDashboardController extends Controller
{
    public function index(): View
    {
        $anneeActive = AnneeScolaire::query()
            ->where('statut', true)
            ->first();

        $inscriptionsActives = $anneeActive
            ? Inscription::query()
                ->where('annee_scolaire_id', $anneeActive->id)
                ->where('statut', 'active')
            : null;

        $eleves = Eleve::query()->count();
        $elevesActifs = Eleve::query()->where('statut', true)->count();
        $nouveauxInscrits = $inscriptionsActives
            ? (clone $inscriptionsActives)
                ->where('date_inscription', '>=', now()->subDays(30))
                ->count()
            : 0;
        $reinscriptions = $inscriptionsActives
            ? (clone $inscriptionsActives)
                ->whereHas('eleve.inscriptions', fn ($inscriptions) => $inscriptions
                    ->where('annee_scolaire_id', '!=', $anneeActive->id)
                    ->where('statut', 'active'))
                ->count()
            : 0;
        $effectifsParClasse = $anneeActive
            ? Classe::query()
                ->with(['niveau', 'option'])
                ->withCount([
                    'inscriptions as inscriptions_actives_count' => fn ($inscriptions) => $inscriptions
                        ->where('annee_scolaire_id', $anneeActive->id)
                        ->where('statut', 'active'),
                ])
                ->where('statut', true)
                ->orderBy('nom')
                ->get()
            : collect();
        $inscriptionsRecentes = $anneeActive
            ? Inscription::query()
                ->with(['eleve', 'classe.niveau', 'classe.option'])
                ->where('annee_scolaire_id', $anneeActive->id)
                ->latest('date_inscription')
                ->limit(8)
                ->get()
            : collect();

        $alertes = collect();

        if ($anneeActive === null) {
            $alertes->push([
                'niveau' => 'warning',
                'message' => 'Aucune année scolaire n’est active.',
            ]);
        } elseif ($nouveauxInscrits === 0) {
            $alertes->push([
                'niveau' => 'info',
                'message' => 'Aucune nouvelle inscription n’a été enregistrée au cours des 30 derniers jours.',
            ]);
        }

        return view('secretary.dashboard', [
            'anneeActive' => $anneeActive,
            'eleves' => $eleves,
            'elevesActifs' => $elevesActifs,
            'nouveauxInscrits' => $nouveauxInscrits,
            'reinscriptions' => $reinscriptions,
            'inscriptionsActives' => $inscriptionsActives?->count() ?? 0,
            'effectifsParClasse' => $effectifsParClasse,
            'inscriptionsRecentes' => $inscriptionsRecentes,
            'alertes' => $alertes,
        ]);
    }
}
