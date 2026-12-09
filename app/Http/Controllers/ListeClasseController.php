<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Option;
use App\Models\Niveau;
use Illuminate\Http\Request;

class ListeClasseController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer les années scolaires
        $anneesScolaires = AnneeScolaire::orderBy(
            'date_debut',
            'desc'
        )->get();

        // Récupérer les degrés actifs
        $niveaux = Niveau::where('statut', true)
            ->orderBy('ordre')
            ->get();

        // Récupérer les options actives
        $options = Option::with('section')
            ->where('statut', true)
            ->orderBy('nom')
            ->get();

        // Récupérer les classes actives
        $classes = Classe::with(['niveau', 'option'])
            ->where('statut', true)
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        // Récupérer les classes parallèles disponibles
        $paralleles = $classes->pluck('nom')
            ->unique()
            ->sort()
            ->values();

        // Récupérer les filtres sélectionnés
        $anneeScolaireId = $request->annee_scolaire_id;
        $niveauId = $request->niveau_id;
        $optionId = $request->option_id;
        $parallele = $request->parallele;
        $classeId = $request->classe_id;

        // Préparer la requête des inscriptions
        $inscriptions = Inscription::with([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ])->where('inscriptions.statut', 'active');

        // Filtrer par année scolaire
        if ($anneeScolaireId) {
            $inscriptions->where(
                'inscriptions.annee_scolaire_id',
                $anneeScolaireId
            );
        }

        // Filtrer par degré
        if ($niveauId) {
            $inscriptions->whereHas('classe', function ($query) use ($niveauId) {
                $query->where('niveau_id', $niveauId);
            });
        }

        // Filtrer par option
        if ($optionId) {
            $inscriptions->whereHas('classe', function ($query) use ($optionId) {
                $query->where('option_id', $optionId);
            });
        }

        // Filtrer par classe parallèle
        if ($parallele) {
            $inscriptions->whereHas('classe', function ($query) use ($parallele) {
                $query->where('nom', $parallele);
            });
        }

        // Filtrer par classe précise
        if ($classeId) {
            $inscriptions->where(
                'inscriptions.classe_id',
                $classeId
            );
        }

        // Trier les résultats par ordre alphabétique
        $inscriptions = $inscriptions
            ->join(
                'eleves',
                'inscriptions.eleve_id',
                '=',
                'eleves.id'
            )
            ->select('inscriptions.*')
            ->orderBy('eleves.nom')
            ->orderBy('eleves.postnom')
            ->get();

        return view('listes_classes.index', compact(
            'anneesScolaires',
            'niveaux',
            'options',
            'classes',
            'paralleles',
            'inscriptions',
            'anneeScolaireId',
            'niveauId',
            'optionId',
            'parallele',
            'classeId'
        ));
    }
}
