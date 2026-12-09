<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\PaiementFraisScolaire;
use App\Models\TarifFraisScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaiementFraisScolaireController extends Controller
{
    // Afficher la liste des paiements
    public function index()
    {
        $paiements = PaiementFraisScolaire::with([
            'inscription.eleve',
            'inscription.classe.niveau',
            'tarifFraisScolaire.typeFraisScolaire',
            'tarifFraisScolaire.niveau',
        ])
            ->latest('date_paiement')
            ->paginate(15);

        return view('paiements_frais_scolaires.index', compact('paiements'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $inscriptions = Inscription::with([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ])
            ->where('statut', 'active')
            ->orderBy('id', 'desc')
            ->get();

        $tarifs = TarifFraisScolaire::with([
            'typeFraisScolaire',
            'niveau',
            'anneeScolaire',
        ])
            ->where('statut', true)
            ->get();

        return view('paiements_frais_scolaires.create', compact(
            'inscriptions',
            'tarifs'
        ));
    }

    // Enregistrer un nouveau paiement
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'inscription_id' => [
                'required',
                'exists:inscriptions,id',
            ],
            'tarif_frais_scolaire_id' => [
                'required',
                'exists:tarif_frais_scolaires,id',
            ],
            'date_paiement' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'montant_paye' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'mode_paiement' => [
                'required',
                'in:especes,banque,mobile_money',
            ],
            'reference_transaction' => [
                'nullable',
                'string',
                'max:255',
            ],
            'observation' => [
                'nullable',
                'string',
            ],
        ]);

        $paiement = DB::transaction(function () use ($donnees) {

            $inscription = Inscription::with('classe.niveau')
                ->findOrFail($donnees['inscription_id']);

            // Verrouiller le tarif pendant le contrôle et l'enregistrement
            $tarif = TarifFraisScolaire::where(
                'id',
                $donnees['tarif_frais_scolaire_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Vérifier que l'inscription est active
            if ($inscription->statut !== 'active') {
                throw ValidationException::withMessages([
                    'inscription_id' => 'Cette inscription n\'est pas active.',
                ]);
            }

            // Vérifier que le tarif est actif
            if (!$tarif->statut) {
                throw ValidationException::withMessages([
                    'tarif_frais_scolaire_id' => 'Ce tarif n\'est pas actif.',
                ]);
            }

            // Vérifier la correspondance entre niveau et année scolaire
            if (
                $inscription->classe->niveau_id != $tarif->niveau_id ||
                $inscription->annee_scolaire_id != $tarif->annee_scolaire_id
            ) {
                throw ValidationException::withMessages([
                    'tarif_frais_scolaire_id' =>
                        'Le tarif choisi ne correspond pas au degré / niveau et à l\'année scolaire de l\'inscription.',
                ]);
            }

            // Déterminer le nombre de périodes dans l'année
            $multiplicateur = match ($tarif->periodicite) {
                'trimestrielle' => 3,
                'mensuelle' => 12,
                'annuelle', 'unique' => 1,
                default => 1,
            };

            // Calculer le montant total attendu pour l'année
            $montantUnitaire = (int) round((float) $tarif->montant * 100);

            $montantTotalAttendu = $montantUnitaire * $multiplicateur;

            // Calculer le total déjà payé pour cet élève et ce tarif
            $totalDejaPaye = PaiementFraisScolaire::where(
                'inscription_id',
                $inscription->id
            )
                ->where('tarif_frais_scolaire_id', $tarif->id)
                ->sum('montant_paye');

            $montantDejaPaye = (int) round((float) $totalDejaPaye * 100);

            $nouveauMontant = (int) round(
                (float) $donnees['montant_paye'] * 100
            );

            // Calculer le solde restant
            $soldeRestant = $montantTotalAttendu - $montantDejaPaye;

            // Refuser un paiement supérieur au solde restant
            if ($nouveauMontant > $soldeRestant) {
                $soldeAffiche = number_format(
                    max(0, $soldeRestant) / 100,
                    2,
                    ',',
                    ' '
                );

                throw ValidationException::withMessages([
                    'montant_paye' =>
                        'Le montant dépasse le solde restant. Montant maximal autorisé : '
                        . $soldeAffiche . ' ' . $tarif->devise . '.',
                ]);
            }

            // Créer le paiement
            $paiement = PaiementFraisScolaire::create([
                'inscription_id' => $donnees['inscription_id'],
                'tarif_frais_scolaire_id' => $donnees['tarif_frais_scolaire_id'],
                'numero_recu' => 'TEMP-' . Str::uuid(),
                'date_paiement' => $donnees['date_paiement'],
                'montant_paye' => $donnees['montant_paye'],
                'devise' => $tarif->devise,
                'mode_paiement' => $donnees['mode_paiement'],
                'reference_transaction' => $donnees['reference_transaction'] ?? null,
                'observation' => $donnees['observation'] ?? null,
            ]);

            // Générer le numéro définitif du reçu
            $paiement->update([
                'numero_recu' => 'JIK-' .
                    now()->format('Y') . '-' .
                    str_pad($paiement->id, 6, '0', STR_PAD_LEFT),
            ]);

            return $paiement;
        });

        return redirect()
            ->route('paiements_frais_scolaires.show', $paiement)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    // Afficher les détails d'un paiement
    public function show(PaiementFraisScolaire $paiements_frais_scolaire)
    {
        $paiements_frais_scolaire->load([
            'inscription.eleve',
            'inscription.classe.niveau',
            'inscription.anneeScolaire',
            'tarifFraisScolaire.typeFraisScolaire',
            'tarifFraisScolaire.niveau',
        ]);

        return view('paiements_frais_scolaires.show', [
            'paiement' => $paiements_frais_scolaire,
        ]);
    }

    // Les paiements enregistrés ne sont pas modifiables directement
    public function edit(PaiementFraisScolaire $paiements_frais_scolaire)
    {
        abort(403, 'Un paiement enregistré ne peut pas être modifié directement.');
    }

    public function update(
        Request $request,
        PaiementFraisScolaire $paiements_frais_scolaire
    ) {
        abort(403, 'Un paiement enregistré ne peut pas être modifié directement.');
    }

    // Les paiements doivent être conservés pour assurer la traçabilité
    public function destroy(PaiementFraisScolaire $paiements_frais_scolaire)
    {
        abort(403, 'Un paiement enregistré ne peut pas être supprimé directement.');
    }
}
