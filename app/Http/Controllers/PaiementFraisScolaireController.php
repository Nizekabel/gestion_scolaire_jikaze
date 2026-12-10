<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\PaiementFraisScolaire;
use App\Models\TarifFraisScolaire;
use App\Models\TypeFraisScolaire;
use App\Models\User;
use App\Notifications\RoleNotification;
use App\Services\JournalActiviteService;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaiementFraisScolaireController extends Controller
{
    // Afficher la liste des paiements
    public function index(Request $request)
    {
        $filters = $request->validate([
            'annee_scolaire_id' => ['nullable', 'integer', 'exists:annee_scolaires,id'],
            'classe_id' => ['nullable', 'integer', 'exists:classes,id'],
            'eleve_id' => ['nullable', 'integer', 'exists:eleves,id'],
            'type_frais_scolaire_id' => ['nullable', 'integer', 'exists:type_frais_scolaires,id'],
            'periodicite' => ['nullable', 'in:annuelle,unique,trimestrielle,mensuelle'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        $paiements = PaiementFraisScolaire::with([
            'inscription.eleve',
            'inscription.classe.niveau',
            'tarifFraisScolaire.typeFraisScolaire',
            'tarifFraisScolaire.niveau',
        ])
            ->when($filters['annee_scolaire_id'] ?? null, fn ($query, int $anneeId) => $query
                ->whereHas('inscription', fn ($inscriptions) => $inscriptions
                    ->where('annee_scolaire_id', $anneeId)))
            ->when($filters['classe_id'] ?? null, fn ($query, int $classeId) => $query
                ->whereHas('inscription', fn ($inscriptions) => $inscriptions
                    ->where('classe_id', $classeId)))
            ->when($filters['eleve_id'] ?? null, fn ($query, int $eleveId) => $query
                ->whereHas('inscription', fn ($inscriptions) => $inscriptions
                    ->where('eleve_id', $eleveId)))
            ->when($filters['type_frais_scolaire_id'] ?? null, fn ($query, int $typeId) => $query
                ->whereHas('tarifFraisScolaire', fn ($tarifs) => $tarifs
                    ->where('type_frais_scolaire_id', $typeId)))
            ->when($filters['periodicite'] ?? null, fn ($query, string $periodicite) => $query
                ->whereHas('tarifFraisScolaire', fn ($tarifs) => $tarifs
                    ->where('periodicite', $periodicite)))
            ->when($filters['date_debut'] ?? null, fn ($query, string $date) => $query
                ->whereDate('date_paiement', '>=', $date))
            ->when($filters['date_fin'] ?? null, fn ($query, string $date) => $query
                ->whereDate('date_paiement', '<=', $date))
            ->latest('date_paiement')
            ->paginate(15)
            ->withQueryString();

        return view('paiements_frais_scolaires.index', [
            'paiements' => $paiements,
            'annees' => AnneeScolaire::query()->orderByDesc('date_debut')->get(),
            'classes' => Classe::query()->with(['niveau', 'option'])->orderBy('nom')->get(),
            'eleves' => Eleve::query()->orderBy('nom')->orderBy('prenom')->get(),
            'typesFrais' => TypeFraisScolaire::query()->orderBy('nom')->get(),
        ]);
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
            if (! $tarif->statut) {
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
                    'tarif_frais_scolaire_id' => 'Le tarif choisi ne correspond pas au degré / niveau et à l\'année scolaire de l\'inscription.',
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
                    'montant_paye' => 'Le montant dépasse le solde restant. Montant maximal autorisé : '
                        .$soldeAffiche.' '.$tarif->devise.'.',
                ]);
            }

            // Créer le paiement
            $paiement = PaiementFraisScolaire::create([
                'inscription_id' => $donnees['inscription_id'],
                'tarif_frais_scolaire_id' => $donnees['tarif_frais_scolaire_id'],
                'numero_recu' => 'TEMP-'.Str::uuid(),
                'date_paiement' => $donnees['date_paiement'],
                'montant_paye' => $donnees['montant_paye'],
                'devise' => $tarif->devise,
                'mode_paiement' => $donnees['mode_paiement'],
                'reference_transaction' => $donnees['reference_transaction'] ?? null,
                'observation' => $donnees['observation'] ?? null,
            ]);

            // Générer le numéro définitif du reçu
            $paiement->update([
                'numero_recu' => 'JIK-'.
                    now()->format('Y').'-'.
                    str_pad($paiement->id, 6, '0', STR_PAD_LEFT),
            ]);

            return $paiement;
        });

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'création paiement',
            'Paiements',
            'Création d’un paiement scolaire.',
            [
                'paiement_id' => $paiement->id,
                'numero_recu' => $paiement->numero_recu,
                'inscription_id' => $paiement->inscription_id,
            ]
        );

        Notification::send(
            User::query()
                ->where('role', UserRole::Accountant->value)
                ->where('is_active', true)
                ->get(),
            new RoleNotification(
                'Nouveau paiement',
                "Le paiement {$paiement->numero_recu} a été enregistré.",
                'success',
                route('paiements_frais_scolaires.show', $paiement)
            )
        );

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
