<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Eleve;
use App\Models\Inscription;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StatistiqueController extends Controller
{
    public function index(): View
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
        $graphiqueSexe = [];
        $graphiqueNiveaux = [];
        $graphiqueOptions = [];
        $graphiqueClasses = [];
        $graphiqueAges = [];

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

            $donneesSexe = collect([
                ['label' => 'Filles', 'total' => $filles],
                ['label' => 'Garçons', 'total' => $garcons],
                [
                    'label' => 'Autre ou non renseigné',
                    'total' => max(0, $totalInscriptions - $filles - $garcons),
                ],
            ])->filter(fn (array $ligne): bool => $ligne['total'] > 0)
                ->values()
                ->all();

            $graphiqueSexe = $this->preparerDonneesGraphique($donneesSexe);

            // Répartition par niveau
            $repartitionNiveaux = (clone $inscriptions)
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('niveaux', 'classes.niveau_id', '=', 'niveaux.id')
                ->selectRaw('niveaux.nom as niveau, COUNT(*) as total')
                ->groupBy('niveaux.id', 'niveaux.nom')
                ->orderBy('niveaux.ordre')
                ->get();

            $graphiqueNiveaux = $this->preparerDonneesGraphique(
                $repartitionNiveaux->map(fn (object $ligne): array => [
                    'label' => $ligne->niveau,
                    'total' => (int) $ligne->total,
                ])->all()
            );

            // Répartition par option
            $repartitionOptions = (clone $inscriptions)
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('options', 'classes.option_id', '=', 'options.id')
                ->selectRaw('options.nom as option, COUNT(*) as total')
                ->groupBy('options.id', 'options.nom')
                ->orderBy('options.nom')
                ->get();

            $graphiqueOptions = $this->preparerDonneesGraphique(
                $repartitionOptions->map(fn (object $ligne): array => [
                    'label' => $ligne->option,
                    'total' => (int) $ligne->total,
                ])->all()
            );

            // Répartition par classe
            $repartitionClasses = (clone $inscriptions)
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('niveaux', 'classes.niveau_id', '=', 'niveaux.id')
                ->selectRaw('niveaux.nom as niveau, classes.nom as classe, COUNT(*) as total')
                ->groupBy('niveaux.id', 'niveaux.nom', 'niveaux.ordre', 'classes.id', 'classes.nom')
                ->orderBy('niveaux.ordre')
                ->orderBy('classes.nom')
                ->get();

            $graphiqueClasses = $this->preparerDonneesGraphique(
                $repartitionClasses
                    ->sortByDesc('total')
                    ->take(10)
                    ->map(fn (object $ligne): array => [
                        'label' => "{$ligne->niveau} {$ligne->classe}",
                        'total' => (int) $ligne->total,
                    ])
                    ->values()
                    ->all(),
                (int) $repartitionClasses->sum('total')
            );

            // Répartition des élèves par âge et par classe
            $dateDuJour = Carbon::today();

            $homogeneiteAges = (clone $inscriptions)
                ->join('eleves', 'inscriptions.eleve_id', '=', 'eleves.id')
                ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
                ->join('niveaux', 'classes.niveau_id', '=', 'niveaux.id')
                ->whereNotNull('eleves.date_naissance')
                ->whereDate('eleves.date_naissance', '<=', $dateDuJour)
                ->selectRaw('
                    niveaux.nom as niveau,
                    classes.nom as classe,
                    TIMESTAMPDIFF(YEAR, eleves.date_naissance, ?) as age,
                    COUNT(*) as total
                ', [$dateDuJour])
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

            $donneesAges = $homogeneiteAges
                ->groupBy('age')
                ->map(fn (Collection $lignes, int|string $age): array => [
                    'label' => "{$age} ans",
                    'total' => (int) $lignes->sum('total'),
                ])
                ->values()
                ->all();

            $graphiqueAges = $this->preparerDonneesGraphique($donneesAges);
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
            'agesDisponibles',
            'graphiqueSexe',
            'graphiqueNiveaux',
            'graphiqueOptions',
            'graphiqueClasses',
            'graphiqueAges'
        ));
    }

    /**
     * @param  array<int, array{label: string, total: int}>  $donnees
     * @return array<int, array{label: string, total: int, largeur: float, part: float}>
     */
    private function preparerDonneesGraphique(array $donnees, ?int $totalGeneral = null): array
    {
        $maximum = max(array_column($donnees, 'total') ?: [0]);
        $totalGeneral ??= array_sum(array_column($donnees, 'total'));

        return array_map(
            static function (array $ligne) use ($maximum, $totalGeneral): array {
                $total = (int) $ligne['total'];

                return [
                    'label' => $ligne['label'],
                    'total' => $total,
                    'largeur' => $maximum > 0 ? round($total / $maximum * 100, 1) : 0.0,
                    'part' => $totalGeneral > 0 ? round($total / $totalGeneral * 100, 1) : 0.0,
                ];
            },
            $donnees
        );
    }
}
