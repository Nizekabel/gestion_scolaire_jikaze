<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatistiqueController extends Controller
{
    public function index()
    {
        // Récupérer l'année scolaire active
        $anneeScolaire = AnneeScolaire::where('statut', true)->first();

        // Nombre total d'élèves enregistrés
        $totalEleves = Eleve::count();

        // Valeurs initiales des statistiques
        $totalInscriptions = 0;
        $filles = 0;
        $garcons = 0;
        $repartitionNiveaux = collect();
        $repartitionOptions = collect();
        $repartitionClasses = collect();
        $homogeneiteAges = collect();
        $agesDisponibles = collect();

        if ($anneeScolaire) {

            $inscriptions = Inscription::where(
                'inscriptions.annee_scolaire_id',
                $anneeScolaire->id
            )->where('inscriptions.statut', 'active');

            // Nombre total d'inscriptions actives
            $totalInscriptions = (clone $inscriptions)->count();

            // Nombre de filles inscrites
            $filles = (clone $inscriptions)
                ->whereHas('eleve', function ($query) {
                    $query->where('sexe', 'F');
                })->count();

            // Nombre de garçons inscrits
            $garcons = (clone $inscriptions)
                ->whereHas('eleve', function ($query) {
                    $query->where('sexe', 'M');
                })->count();

            // Répartition par niveau
            $repartitionNiveaux = (clone $inscriptions)
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('niveaux', 'classes.niveau_id', '=', 'niveaux.id')
                ->selectRaw('niveaux.nom as niveau, COUNT(*) as total')
                ->groupBy('niveaux.id', 'niveaux.nom')
                ->orderBy('niveaux.ordre')
                ->get();

            // Répartition par option
            $repartitionOptions = (clone $inscriptions)
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('options', 'classes.option_id', '=', 'options.id')
                ->selectRaw('options.nom as option, COUNT(*) as total')
                ->groupBy('options.id', 'options.nom')
                ->orderBy('options.nom')
                ->get();

            // Répartition par classe
            $repartitionClasses = (clone $inscriptions)
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('niveaux', 'classes.niveau_id', '=', 'niveaux.id')
                ->selectRaw('niveaux.nom as niveau, classes.nom as classe, COUNT(*) as total')
                ->groupBy('niveaux.id', 'niveaux.nom', 'niveaux.ordre', 'classes.id', 'classes.nom')
                ->orderBy('niveaux.ordre')
                ->orderBy('classes.nom')
                ->get();

            // Répartition des élèves par âge et par classe
            $dateDuJour = Carbon::today();

            $homogeneiteAges = (clone $inscriptions)
                ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('niveaux', 'classes.niveau_id', '=', 'niveaux.id')
                ->whereNotNull('eleves.date_naissance')
                ->whereDate('eleves.date_naissance', '<=', $dateDuJour)
                ->selectRaw("
                    niveaux.nom as niveau,
                    classes.nom as classe,
                    TIMESTAMPDIFF(YEAR, eleves.date_naissance, ?) as age,
                    COUNT(*) as total
                ", [$dateDuJour])
                ->groupBy('niveaux.id', 'niveaux.nom', 'niveaux.ordre', 'classes.id', 'classes.nom', 'age')
                ->orderBy('niveaux.ordre')
                ->orderBy('classes.nom')
                ->orderBy('age')
                ->get();

            // Liste de tous les âges présents
            $agesDisponibles = $homogeneiteAges
                ->pluck('age')
                ->unique()
                ->sort()
                ->values();
        }

        return view('statistiques.index', compact(
            'anneeScolaire',
            'totalEleves',
            'totalInscriptions',
            'filles',
            'garcons',
            'repartitionNiveaux',
            'repartitionOptions',
            'repartitionClasses',
            'homogeneiteAges',
            'agesDisponibles'
        ));
    }
}
