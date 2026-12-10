<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Inscription;
use App\Models\PaiementFraisScolaire;
use App\Models\TarifFraisScolaire;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DemoPaiementsFraisScolairesSeeder extends Seeder
{
    private const OBSERVATION_FICTIVE = 'PAIEMENT FICTIF DE DÉMONSTRATION — ne constitue pas un encaissement réel.';

    /**
     * @var array<int, array{matricule: string, type_frais: string, montant: int, mode_paiement: string}>
     */
    private const PAIEMENTS = [
        [
            'matricule' => 'DEMO-NK-2026-0001',
            'type_frais' => 'Minerval',
            'montant' => 10000,
            'mode_paiement' => 'especes',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0002',
            'type_frais' => 'Frais d’inscription',
            'montant' => 10000,
            'mode_paiement' => 'mobile_money',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0003',
            'type_frais' => 'Frais de fonctionnement',
            'montant' => 2500,
            'mode_paiement' => 'banque',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0004',
            'type_frais' => 'Frais de bulletin',
            'montant' => 500,
            'mode_paiement' => 'especes',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0005',
            'type_frais' => 'Frais d’examens',
            'montant' => 1000,
            'mode_paiement' => 'mobile_money',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0006',
            'type_frais' => 'Transport scolaire',
            'montant' => 10000,
            'mode_paiement' => 'banque',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0007',
            'type_frais' => 'Frais de construction et d’équipement',
            'montant' => 2500,
            'mode_paiement' => 'especes',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0008',
            'type_frais' => 'Frais de bibliothèque',
            'montant' => 1000,
            'mode_paiement' => 'mobile_money',
        ],
    ];

    public function run(): void
    {
        $annee = AnneeScolaire::query()
            ->where('statut', true)
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->first();

        if ($annee === null) {
            throw new RuntimeException('Aucune année scolaire active n’a été trouvée.');
        }

        DB::transaction(function () use ($annee): void {
            $anneeReference = Str::slug($annee->nom);

            foreach (self::PAIEMENTS as $index => $donnees) {
                $numeroSequence = $index + 1;
                $numeroRecu = sprintf(
                    'DEMO-%s-PAI-%03d',
                    $anneeReference,
                    $numeroSequence
                );

                if (PaiementFraisScolaire::query()->where('numero_recu', $numeroRecu)->exists()) {
                    continue;
                }

                $inscription = Inscription::query()
                    ->with('classe')
                    ->where('annee_scolaire_id', $annee->id)
                    ->where('statut', 'active')
                    ->whereHas(
                        'eleve',
                        fn (Builder $query): Builder => $query->where(
                            'matricule',
                            $donnees['matricule']
                        )
                    )
                    ->first();

                if ($inscription === null) {
                    throw new RuntimeException(
                        "L’inscription démo active de « {$donnees['matricule']} » est introuvable."
                    );
                }

                $tarif = TarifFraisScolaire::query()
                    ->where('annee_scolaire_id', $annee->id)
                    ->where('niveau_id', $inscription->classe->niveau_id)
                    ->where('statut', true)
                    ->whereHas(
                        'typeFraisScolaire',
                        fn (Builder $query): Builder => $query->where(
                            'nom',
                            $donnees['type_frais']
                        )
                    )
                    ->first();

                if ($tarif === null) {
                    throw new RuntimeException(
                        "Le tarif actif « {$donnees['type_frais']} » pour {$donnees['matricule']} est introuvable."
                    );
                }

                $multiplicateur = match ($tarif->periodicite) {
                    'trimestrielle' => 3,
                    'mensuelle' => 12,
                    'annuelle', 'unique' => 1,
                    default => 1,
                };
                $montantAttenduEnCentimes = (int) round((float) $tarif->montant * 100)
                    * $multiplicateur;
                $montantDejaPayeEnCentimes = (int) round(
                    (float) PaiementFraisScolaire::query()
                        ->where('inscription_id', $inscription->id)
                        ->where('tarif_frais_scolaire_id', $tarif->id)
                        ->sum('montant_paye') * 100
                );
                $montantDemoEnCentimes = $donnees['montant'] * 100;

                if (
                    $montantDejaPayeEnCentimes + $montantDemoEnCentimes
                    > $montantAttenduEnCentimes
                ) {
                    throw new RuntimeException(
                        "Le paiement démo de « {$donnees['matricule']} » dépasserait le tarif « {$donnees['type_frais']} »."
                    );
                }

                PaiementFraisScolaire::query()->create([
                    'inscription_id' => $inscription->id,
                    'tarif_frais_scolaire_id' => $tarif->id,
                    'numero_recu' => $numeroRecu,
                    'date_paiement' => now()->subDays($numeroSequence)->toDateString(),
                    'montant_paye' => $donnees['montant'],
                    'devise' => $tarif->devise,
                    'mode_paiement' => $donnees['mode_paiement'],
                    'reference_transaction' => sprintf(
                        'DEMO-TXN-%s-%03d',
                        $anneeReference,
                        $numeroSequence
                    ),
                    'observation' => self::OBSERVATION_FICTIVE,
                ]);
            }
        });
    }
}
