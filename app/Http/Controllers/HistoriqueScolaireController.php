<?php

namespace App\Http\Controllers;

use App\Models\Eleve;

class HistoriqueScolaireController extends Controller
{
    // Afficher l'historique scolaire d'un élève
    public function show(Eleve $eleve)
    {
        $eleve->load([
            'inscriptions.anneeScolaire',
            'inscriptions.classe.niveau',
            'inscriptions.classe.option',
            'changementsClasses.anneeScolaire',
            'changementsClasses.ancienneClasse.niveau',
            'changementsClasses.ancienneClasse.option',
            'changementsClasses.nouvelleClasse.niveau',
            'changementsClasses.nouvelleClasse.option',
        ]);

        // Classer les inscriptions de la plus récente à la plus ancienne.
        $inscriptions = $eleve->inscriptions
            ->sortByDesc(function ($inscription) {
                return $inscription->anneeScolaire->date_debut;
            });

        // Classer les changements du plus récent au plus ancien.
        $changements = $eleve->changementsClasses
            ->sortByDesc('date_changement');

        return view('historiques_scolaires.show', compact(
            'eleve',
            'inscriptions',
            'changements'
        ));
    }
}
