<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\AnneeScolaire;
use App\Models\TarifFraisScolaire;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class EtatFinancierController extends Controller
{
    // Afficher les états financiers des élèves
    public function index(Request $request)
    {
        // Récupérer les années scolaires
        $anneesScolaires = AnneeScolaire::orderBy('nom', 'desc')
            ->get();

        // Construire la requête des inscriptions actives
        $requete = Inscription::with([
            'eleve',
            'classe.niveau',
            'anneeScolaire',
        ])->where('statut', 'active');

        // Filtrer par année scolaire
        if ($request->filled('annee_scolaire_id')) {
            $requete->where(
                'annee_scolaire_id',
                $request->annee_scolaire_id
            );
        }

        // Rechercher un élève par matricule ou par nom
        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $requete->whereHas('eleve', function ($query) use ($recherche) {
                $query->where('matricule', 'like', "%{$recherche}%")
                    ->orWhere('nom', 'like', "%{$recherche}%")
                    ->orWhere('postnom', 'like', "%{$recherche}%")
                    ->orWhere('prenom', 'like', "%{$recherche}%");
            });
        }

        /*
         * Récupérer toutes les inscriptions correspondant
         * aux filtres avant la pagination.
         */
        $inscriptions = $requete->latest('id')->get();

        // Préparer les données financières de chaque inscription
        foreach ($inscriptions as $inscription) {

            $tarifs = TarifFraisScolaire::with('typeFraisScolaire')
                ->where('niveau_id', $inscription->classe->niveau_id)
                ->where(
                    'annee_scolaire_id',
                    $inscription->annee_scolaire_id
                )
                ->where('statut', true)
                ->get();

            $details = [];

            foreach ($tarifs as $tarif) {

                // Déterminer le nombre de périodes dans l'année
                $multiplicateur = match ($tarif->periodicite) {
                    'trimestrielle' => 3,
                    'mensuelle' => 12,
                    'annuelle', 'unique' => 1,
                    default => 1,
                };

                // Calculer le montant total attendu
                $montantAttendu = (float) $tarif->montant
                    * $multiplicateur;

                // Calculer le montant payé
                $montantPaye = $inscription->paiements()
                    ->where('tarif_frais_scolaire_id', $tarif->id)
                    ->sum('montant_paye');

                // Calculer le solde restant
                $solde = $montantAttendu - (float) $montantPaye;

                $details[] = [
                    'type_frais' => $tarif->typeFraisScolaire->nom,
                    'periodicite' => $tarif->periodicite,
                    'montant_unitaire' => (float) $tarif->montant,
                    'montant_attendu' => $montantAttendu,
                    'montant_paye' => (float) $montantPaye,
                    'solde' => $solde,
                    'devise' => $tarif->devise,
                ];
            }

            // Calculer les totaux financiers de chaque élève
            $totaux = [];

            foreach ($details as $detail) {

                $devise = $detail['devise'];

                if (!isset($totaux[$devise])) {
                    $totaux[$devise] = [
                        'attendu' => 0,
                        'paye' => 0,
                        'solde' => 0,
                    ];
                }

                $totaux[$devise]['attendu'] += $detail['montant_attendu'];
                $totaux[$devise]['paye'] += $detail['montant_paye'];
                $totaux[$devise]['solde'] += $detail['solde'];
            }

            $inscription->details_financiers = $details;
            $inscription->totaux_financiers = $totaux;
        }

        /*
         * FILTRE DES ÉLÈVES AYANT UN SOLDE IMPAYÉ
         */
        if ($request->input('situation') === 'impayes') {

            $inscriptions = $inscriptions->filter(function ($inscription) {

                foreach ($inscription->totaux_financiers as $total) {
                    if ($total['solde'] > 0.009) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        /*
         * CALCUL DES TOTAUX GÉNÉRAUX
         * Les totaux sont calculés après le filtre.
         */
        $totauxGeneraux = [];

        foreach ($inscriptions as $inscription) {

            foreach ($inscription->totaux_financiers as $devise => $total) {

                if (!isset($totauxGeneraux[$devise])) {
                    $totauxGeneraux[$devise] = [
                        'attendu' => 0,
                        'paye' => 0,
                        'solde' => 0,
                    ];
                }

                $totauxGeneraux[$devise]['attendu'] += $total['attendu'];
                $totauxGeneraux[$devise]['paye'] += $total['paye'];
                $totauxGeneraux[$devise]['solde'] += $total['solde'];
            }
        }

        /*
         * PAGINATION DES RÉSULTATS APRÈS LE FILTRE
         */
        $parPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $inscriptionsPage = $inscriptions
            ->slice(($page - 1) * $parPage, $parPage)
            ->values();

        $inscriptions = new LengthAwarePaginator(
            $inscriptionsPage,
            $inscriptions->count(),
            $parPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('etats_financiers.index', compact(
            'inscriptions',
            'anneesScolaires',
            'totauxGeneraux'
        ));
    }
}
