<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Inscription;
use App\Models\PaiementFraisScolaire;
use App\Models\TarifFraisScolaire;
use App\Models\TypeFraisScolaire;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class FinanceDashboardController extends Controller
{
    public function index(): View
    {
        $anneeActive = AnneeScolaire::query()
            ->where('statut', true)
            ->first();
        $today = now()->startOfDay();

        $hasFinanceTables = Schema::hasTable('paiement_frais_scolaires')
            && Schema::hasTable('tarif_frais_scolaires')
            && Schema::hasTable('type_frais_scolaires');

        $recettesJour = $hasFinanceTables
            ? PaiementFraisScolaire::query()
                ->whereDate('date_paiement', $today)
                ->sum('montant_paye')
            : 0;
        $recettesSemaine = $hasFinanceTables
            ? PaiementFraisScolaire::query()
                ->whereBetween('date_paiement', [$today->copy()->startOfWeek(), $today->copy()->endOfWeek()])
                ->sum('montant_paye')
            : 0;
        $recettesMois = $hasFinanceTables
            ? PaiementFraisScolaire::query()
                ->whereYear('date_paiement', $today->year)
                ->whereMonth('date_paiement', $today->month)
                ->sum('montant_paye')
            : 0;
        $recettesAnnee = $hasFinanceTables && $anneeActive
            ? PaiementFraisScolaire::query()
                ->whereHas('inscription', fn ($inscriptions) => $inscriptions
                    ->where('annee_scolaire_id', $anneeActive->id))
                ->sum('montant_paye')
            : 0;

        $paiements = $hasFinanceTables ? PaiementFraisScolaire::query()->count() : 0;
        $montantTotal = $hasFinanceTables ? PaiementFraisScolaire::query()->sum('montant_paye') : 0;
        $elevesAyantPaye = $hasFinanceTables && $anneeActive
            ? PaiementFraisScolaire::query()
                ->whereHas('inscription', fn ($inscriptions) => $inscriptions
                    ->where('annee_scolaire_id', $anneeActive->id)
                    ->where('statut', 'active'))
                ->distinct('inscription_id')
                ->count('inscription_id')
            : 0;

        $inscriptionsActives = $anneeActive
            ? Inscription::query()
                ->with(['eleve', 'classe.niveau'])
                ->where('annee_scolaire_id', $anneeActive->id)
                ->where('statut', 'active')
                ->get()
            : collect();

        $tarifsActifs = $hasFinanceTables && $anneeActive
            ? TarifFraisScolaire::query()
                ->where('annee_scolaire_id', $anneeActive->id)
                ->where('statut', true)
                ->get()
            : collect();

        $paiementsParInscription = ! $hasFinanceTables || $inscriptionsActives->isEmpty()
            ? collect()
            : PaiementFraisScolaire::query()
                ->whereIn('inscription_id', $inscriptionsActives->modelKeys())
                ->selectRaw('inscription_id, SUM(montant_paye) as total')
                ->groupBy('inscription_id')
                ->get()
                ->keyBy('inscription_id');

        $situationParClasse = $inscriptionsActives
            ->groupBy('classe_id')
            ->map(function ($inscriptions, int|string $classeId) use (
                $tarifsActifs,
                $paiementsParInscription
            ): array {
                $classe = $inscriptions->first()->classe;
                $payes = 0;
                $impayes = 0;

                foreach ($inscriptions as $inscription) {
                    $tarifsEleve = $tarifsActifs->where(
                        'niveau_id',
                        $inscription->classe->niveau_id
                    );
                    $attendu = $tarifsEleve->sum(fn (TarifFraisScolaire $tarif): float => (
                        (float) $tarif->montant * match ($tarif->periodicite) {
                            'trimestrielle' => 3,
                            'mensuelle' => 12,
                            default => 1,
                        }
                    ));
                    $paye = (float) ($paiementsParInscription->get($inscription->id)?->total ?? 0);

                    if ($attendu > 0 && $paye >= $attendu) {
                        $payes++;
                    } else {
                        $impayes++;
                    }
                }

                return [
                    'classe' => $classe,
                    'payes' => $payes,
                    'impayes' => $impayes,
                ];
            })
            ->values();

        $elevesImpayes = $situationParClasse->sum('impayes');
        $dernieresOperations = $hasFinanceTables
            ? PaiementFraisScolaire::query()
                ->with([
                    'inscription.eleve',
                    'tarifFraisScolaire.typeFraisScolaire',
                ])
                ->latest('date_paiement')
                ->limit(8)
                ->get()
            : collect();

        return view('finance.dashboard', [
            'anneeActive' => $anneeActive,
            'recettesJour' => $recettesJour,
            'recettesSemaine' => $recettesSemaine,
            'recettesMois' => $recettesMois,
            'recettesAnnee' => $recettesAnnee,
            'paiements' => $paiements,
            'montantTotal' => $montantTotal,
            'elevesAyantPaye' => $elevesAyantPaye,
            'elevesImpayes' => $elevesImpayes,
            'situationParClasse' => $situationParClasse,
            'dernieresOperations' => $dernieresOperations,
            'tarifsActifs' => $hasFinanceTables
                ? TarifFraisScolaire::query()->where('statut', true)->count()
                : 0,
            'typesActifs' => $hasFinanceTables
                ? TypeFraisScolaire::query()->where('statut', true)->count()
                : 0,
        ]);
    }
}
