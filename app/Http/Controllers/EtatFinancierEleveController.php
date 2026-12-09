<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\TarifFraisScolaire;

class EtatFinancierEleveController extends Controller
{
    // Afficher l'état financier individuel d'un élève
    public function show(Inscription $inscription)
    {
        // Vérifier que l'inscription est active
        abort_if($inscription->statut !== 'active', 404);

        // Charger les informations de l'élève et de son inscription
        $inscription->load([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ]);

        // Récupérer les tarifs applicables au niveau et à l'année
        $tarifs = TarifFraisScolaire::with('typeFraisScolaire')
            ->where('niveau_id', $inscription->classe->niveau_id)
            ->where('annee_scolaire_id', $inscription->annee_scolaire_id)
            ->where('statut', true)
            ->get();

        $details = [];
        $totaux = [];

        foreach ($tarifs as $tarif) {

            $multiplicateur = match ($tarif->periodicite) {
                'trimestrielle' => 3,
                'mensuelle' => 12,
                'annuelle', 'unique' => 1,
                default => 1,
            };

            $montantAttendu = (float) $tarif->montant * $multiplicateur;

            $montantPaye = $inscription->paiements()
                ->where('tarif_frais_scolaire_id', $tarif->id)
                ->sum('montant_paye');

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

            $devise = $tarif->devise;

            if (!isset($totaux[$devise])) {
                $totaux[$devise] = [
                    'attendu' => 0,
                    'paye' => 0,
                    'solde' => 0,
                ];
            }

            $totaux[$devise]['attendu'] += $montantAttendu;
            $totaux[$devise]['paye'] += (float) $montantPaye;
            $totaux[$devise]['solde'] += $solde;
        }

        return view('etats_financiers.eleve', compact(
            'inscription',
            'details',
            'totaux'
        ));
    }
}
