<?php

namespace App\Http\Controllers;

use App\Models\PaiementFraisScolaire;
use App\Models\TypeFraisScolaire;
use App\Models\Classe;
use Illuminate\Http\Request;

class CarnetRecuController extends Controller
{
    // Afficher le carnet de tous les reçus
    public function index(Request $request)
    {
        $requete = PaiementFraisScolaire::with([
            'inscription.eleve',
            'inscription.classe.niveau',
            'inscription.anneeScolaire',
            'tarifFraisScolaire.typeFraisScolaire',
        ]);

        // Recherche par numéro de reçu ou informations de l'élève
        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $requete->where(function ($query) use ($recherche) {
                $query->where('numero_recu', 'like', "%{$recherche}%")
                    ->orWhereHas('inscription.eleve', function ($eleve) use ($recherche) {
                        $eleve->where('matricule', 'like', "%{$recherche}%")
                            ->orWhere('nom', 'like', "%{$recherche}%")
                            ->orWhere('postnom', 'like', "%{$recherche}%")
                            ->orWhere('prenom', 'like', "%{$recherche}%");
                    });
            });
        }

        // Filtrer par date de début
        if ($request->filled('date_debut')) {
            $requete->whereDate('date_paiement', '>=', $request->date_debut);
        }

        // Filtrer par date de fin
        if ($request->filled('date_fin')) {
            $requete->whereDate('date_paiement', '<=', $request->date_fin);
        }

        // Filtrer par type de frais
        if ($request->filled('type_frais_scolaire_id')) {
            $requete->whereHas('tarifFraisScolaire', function ($tarif) use ($request) {
                $tarif->where(
                    'type_frais_scolaire_id',
                    $request->type_frais_scolaire_id
                );
            });
        }

        // Filtrer par classe
        if ($request->filled('classe_id')) {
            $requete->whereHas('inscription', function ($inscription) use ($request) {
                $inscription->where('classe_id', $request->classe_id);
            });
        }

        // Calculer le total encaissé selon les filtres
        $totalEncaisse = (clone $requete)->sum('montant_paye');

        // Récapitulatif des encaissements par type de frais
        $recapitulatif = (clone $requete)
            ->join(
                'tarif_frais_scolaires',
                'paiement_frais_scolaires.tarif_frais_scolaire_id',
                '=',
                'tarif_frais_scolaires.id'
            )
            ->join(
                'type_frais_scolaires',
                'tarif_frais_scolaires.type_frais_scolaire_id',
                '=',
                'type_frais_scolaires.id'
            )
            ->select(
                'type_frais_scolaires.id',
                'type_frais_scolaires.nom'
            )
            ->selectRaw('COUNT(paiement_frais_scolaires.id) AS nombre_recus')
            ->selectRaw('SUM(paiement_frais_scolaires.montant_paye) AS total_encaisse')
            ->groupBy(
                'type_frais_scolaires.id',
                'type_frais_scolaires.nom'
            )
            ->orderBy('type_frais_scolaires.nom')
            ->get();

        // Récupérer les reçus avec pagination
        $paiements = $requete
            ->latest('date_paiement')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Récupérer les types de frais
        $typesFrais = TypeFraisScolaire::orderBy('nom')->get();

        // Récupérer les classes avec leur niveau
        $classes = Classe::with('niveau')
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('carnet_recus.index', compact(
            'paiements',
            'totalEncaisse',
            'typesFrais',
            'classes',
            'recapitulatif'
        ));
    }
}
