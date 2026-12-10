<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\JournalActivite;
use App\Models\Matiere;
use App\Models\PaiementFraisScolaire;
use App\Models\Sauvegarde;
use App\Models\User;
use App\UserRole;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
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
                ->count()
            : 0;

        $evaluationsActives = $anneeActive
            ? Evaluation::query()
                ->where('statut', true)
                ->whereHas('periodeScolaire', fn ($query) => $query
                    ->where('annee_scolaire_id', $anneeActive->id))
                ->count()
            : 0;
        $paiements = Schema::hasTable('paiement_frais_scolaires')
            ? PaiementFraisScolaire::query()->count()
            : 0;
        $recettes = Schema::hasTable('paiement_frais_scolaires')
            ? PaiementFraisScolaire::query()->sum('montant_paye')
            : 0;
        $enseignants = User::query()
            ->where('role', UserRole::Teacher->value)
            ->count();
        $dernieresOperations = JournalActivite::query()
            ->with('user')
            ->latest('created_at')
            ->limit(8)
            ->get();
        $dernieresConnexions = User::query()
            ->whereNotNull('last_login_at')
            ->latest('last_login_at')
            ->limit(8)
            ->get();
        $derniereSauvegarde = Sauvegarde::query()
            ->latest('created_at')
            ->first();
        $alertes = collect();

        if ($derniereSauvegarde === null) {
            $alertes->push([
                'niveau' => 'warning',
                'message' => 'Aucune sauvegarde n’a encore été créée.',
            ]);
        } elseif ($derniereSauvegarde->statut !== 'reussie') {
            $alertes->push([
                'niveau' => 'danger',
                'message' => 'La dernière sauvegarde n’a pas réussi.',
            ]);
        }

        if ($anneeActive === null) {
            $alertes->push([
                'niveau' => 'warning',
                'message' => 'Aucune année scolaire n’est active.',
            ]);
        }

        $indicateurs = [
            [
                'label' => 'Total des élèves',
                'valeur' => Eleve::query()->count(),
                'detail' => 'Tous les dossiers',
                'couleur' => 'secondary',
            ],
            [
                'label' => 'Élèves actifs',
                'valeur' => Eleve::query()->where('statut', true)->count(),
                'detail' => 'Élèves enregistrés',
                'couleur' => 'primary',
            ],
            [
                'label' => 'Enseignants',
                'valeur' => $enseignants,
                'detail' => 'Comptes enseignants',
                'couleur' => 'dark',
            ],
            [
                'label' => 'Inscriptions actives',
                'valeur' => $inscriptionsActives,
                'detail' => $anneeActive?->nom ?? 'Aucune année active',
                'couleur' => 'success',
            ],
            [
                'label' => 'Classes actives',
                'valeur' => Classe::query()->where('statut', true)->count(),
                'detail' => 'Classes disponibles',
                'couleur' => 'warning',
            ],
            [
                'label' => 'Matières actives',
                'valeur' => Matiere::query()->where('statut', true)->count(),
                'detail' => 'Matières configurées',
                'couleur' => 'info',
            ],
            [
                'label' => 'Évaluations actives',
                'valeur' => $evaluationsActives,
                'detail' => $anneeActive?->nom ?? 'Aucune année active',
                'couleur' => 'danger',
            ],
            [
                'label' => 'Paiements enregistrés',
                'valeur' => $paiements,
                'detail' => 'Toutes les opérations',
                'couleur' => 'success',
            ],
            [
                'label' => 'Recettes',
                'valeur' => (float) $recettes,
                'detail' => 'Montant cumulé',
                'couleur' => 'primary',
                'monnaie' => true,
            ],
        ];

        $modulesAcademiques = [
            [
                'titre' => 'Élèves',
                'description' => 'Consulter et gérer les dossiers des élèves.',
                'route' => 'eleves.index',
                'initiales' => 'ÉL',
                'couleur' => 'primary',
            ],
            [
                'titre' => 'Inscriptions',
                'description' => 'Suivre les inscriptions par année et par classe.',
                'route' => 'inscriptions.index',
                'initiales' => 'IN',
                'couleur' => 'success',
            ],
            [
                'titre' => 'Classes',
                'description' => 'Organiser les classes et leurs niveaux.',
                'route' => 'classes.index',
                'initiales' => 'CL',
                'couleur' => 'warning',
            ],
            [
                'titre' => 'Matières',
                'description' => 'Gérer les matières et leur mode de cotation.',
                'route' => 'matieres.index',
                'initiales' => 'MA',
                'couleur' => 'info',
            ],
            [
                'titre' => 'Évaluations',
                'description' => 'Planifier les évaluations par période.',
                'route' => 'evaluations.index',
                'initiales' => 'EV',
                'couleur' => 'danger',
            ],
            [
                'titre' => 'Notes',
                'description' => 'Saisir et consulter les notes des élèves.',
                'route' => 'notes.index',
                'initiales' => 'NO',
                'couleur' => 'secondary',
            ],
        ];

        $modulesGestion = [
            [
                'titre' => 'Années scolaires',
                'route' => 'annees_scolaires.index',
                'initiales' => 'AS',
            ],
            [
                'titre' => 'Périodes scolaires',
                'route' => 'periodes_scolaires.index',
                'initiales' => 'PS',
            ],
            [
                'titre' => 'Affectations des matières',
                'route' => 'affectations_matieres.index',
                'initiales' => 'AM',
            ],
            [
                'titre' => 'Cahiers de côtes',
                'route' => 'cahiers_cotes.index',
                'initiales' => 'CC',
            ],
            [
                'titre' => 'Listes des classes',
                'route' => 'listes_classes.index',
                'initiales' => 'LC',
            ],
            [
                'titre' => 'Statistiques scolaires',
                'route' => 'statistiques.index',
                'initiales' => 'ST',
            ],
            [
                'titre' => 'États financiers',
                'route' => 'etats_financiers.index',
                'initiales' => 'EF',
            ],
            [
                'titre' => 'Carnet des reçus',
                'route' => 'carnet_recus.index',
                'initiales' => 'CR',
            ],
        ];

        return view('dashboard', compact(
            'anneeActive',
            'indicateurs',
            'modulesAcademiques',
            'modulesGestion',
            'dernieresOperations',
            'dernieresConnexions',
            'derniereSauvegarde',
            'alertes'
        ));
    }
}
