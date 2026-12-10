<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Niveau;
use App\Models\TarifFraisScolaire;
use App\Models\TypeFraisScolaire;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoFraisScolairesSeeder extends Seeder
{
    private const REFERENCE_DEMO = 'Données de démonstration — montant indicatif non officiel, à valider par l’établissement.';

    public function run(): void
    {
        /** @var array<string, array{description: string, periodicite: string, montants: array<string, int>}> $frais */
        $frais = [
            'Minerval' => [
                'description' => 'Minerval scolaire; tarif indicatif de démonstration, à confirmer par l’établissement.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 27000,
                    '8ème EB' => 30000,
                    '1ère secondaire' => 35000,
                    '2ème secondaire' => 40000,
                    '3ème secondaire' => 45000,
                    '4ème secondaire' => 50000,
                ],
            ],
            'Frais d’inscription' => [
                'description' => 'Frais d’inscription; montant indicatif de démonstration, à confirmer par l’établissement.',
                'periodicite' => 'unique',
                'montants' => [
                    '7ème EB' => 10000,
                    '8ème EB' => 10000,
                    '1ère secondaire' => 15000,
                    '2ème secondaire' => 15000,
                    '3ème secondaire' => 20000,
                    '4ème secondaire' => 25000,
                ],
            ],
            'Frais de fonctionnement' => [
                'description' => 'Contribution de fonctionnement; montant indicatif de démonstration, à confirmer par l’établissement.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 5000,
                    '8ème EB' => 5000,
                    '1ère secondaire' => 10000,
                    '2ème secondaire' => 10000,
                    '3ème secondaire' => 15000,
                    '4ème secondaire' => 20000,
                ],
            ],
            'Frais de bulletin' => [
                'description' => 'Frais de bulletin; montant indicatif de démonstration, à confirmer par l’établissement.',
                'periodicite' => 'trimestrielle',
                'montants' => [
                    '7ème EB' => 1000,
                    '8ème EB' => 1000,
                    '1ère secondaire' => 1500,
                    '2ème secondaire' => 1500,
                    '3ème secondaire' => 2000,
                    '4ème secondaire' => 2500,
                ],
            ],
            'Frais d’examens' => [
                'description' => 'Frais d’examens; montant indicatif de démonstration, à confirmer par l’établissement.',
                'periodicite' => 'trimestrielle',
                'montants' => [
                    '7ème EB' => 2000,
                    '8ème EB' => 2000,
                    '1ère secondaire' => 3000,
                    '2ème secondaire' => 3000,
                    '3ème secondaire' => 4000,
                    '4ème secondaire' => 5000,
                ],
            ],
            'Frais de construction et d’équipement' => [
                'description' => 'Contribution de démonstration pour la construction et l’équipement scolaire.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 5000,
                    '8ème EB' => 5000,
                    '1ère secondaire' => 7500,
                    '2ème secondaire' => 10000,
                    '3ème secondaire' => 12500,
                    '4ème secondaire' => 15000,
                ],
            ],
            'Assurance scolaire' => [
                'description' => 'Assurance scolaire; montant indicatif de démonstration, à confirmer par l’établissement.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 2000,
                    '8ème EB' => 2000,
                    '1ère secondaire' => 3000,
                    '2ème secondaire' => 3000,
                    '3ème secondaire' => 4000,
                    '4ème secondaire' => 5000,
                ],
            ],
            'Carte d’élève' => [
                'description' => 'Frais de carte d’élève; montant indicatif de démonstration.',
                'periodicite' => 'unique',
                'montants' => [
                    '7ème EB' => 1000,
                    '8ème EB' => 1000,
                    '1ère secondaire' => 1500,
                    '2ème secondaire' => 1500,
                    '3ème secondaire' => 2000,
                    '4ème secondaire' => 2500,
                ],
            ],
            'Frais de bibliothèque' => [
                'description' => 'Frais de bibliothèque; montant indicatif de démonstration, selon les services de l’établissement.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 1000,
                    '8ème EB' => 1000,
                    '1ère secondaire' => 2000,
                    '2ème secondaire' => 2000,
                    '3ème secondaire' => 2500,
                    '4ème secondaire' => 3000,
                ],
            ],
            'Laboratoire et travaux pratiques' => [
                'description' => 'Frais de laboratoire et de travaux pratiques; montant indicatif de démonstration.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 2000,
                    '8ème EB' => 3000,
                    '1ère secondaire' => 4000,
                    '2ème secondaire' => 5000,
                    '3ème secondaire' => 7500,
                    '4ème secondaire' => 10000,
                ],
            ],
            'Activités culturelles et sportives' => [
                'description' => 'Participation aux activités scolaires; montant indicatif de démonstration.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '7ème EB' => 1000,
                    '8ème EB' => 1000,
                    '1ère secondaire' => 1500,
                    '2ème secondaire' => 2000,
                    '3ème secondaire' => 2500,
                    '4ème secondaire' => 3000,
                ],
            ],
            'Stage et pratique professionnelle' => [
                'description' => 'Frais de stage/pratique professionnelle; montant indicatif de démonstration.',
                'periodicite' => 'annuelle',
                'montants' => [
                    '3ème secondaire' => 10000,
                    '4ème secondaire' => 15000,
                ],
            ],
            'Transport scolaire' => [
                'description' => 'Service facultatif; tarif mensuel indicatif de démonstration, à adapter à la distance.',
                'periodicite' => 'mensuelle',
                'montants' => [
                    '7ème EB' => 10000,
                    '8ème EB' => 10000,
                    '1ère secondaire' => 15000,
                    '2ème secondaire' => 15000,
                    '3ème secondaire' => 20000,
                    '4ème secondaire' => 25000,
                ],
            ],
            'Internat' => [
                'description' => 'Service facultatif; tarif mensuel indicatif de démonstration, à adapter à l’établissement.',
                'periodicite' => 'mensuelle',
                'montants' => [
                    '7ème EB' => 50000,
                    '8ème EB' => 50000,
                    '1ère secondaire' => 60000,
                    '2ème secondaire' => 60000,
                    '3ème secondaire' => 75000,
                    '4ème secondaire' => 90000,
                ],
            ],
            'Tenue scolaire' => [
                'description' => 'Coût de tenue scolaire; montant unique indicatif de démonstration.',
                'periodicite' => 'unique',
                'montants' => [
                    '7ème EB' => 20000,
                    '8ème EB' => 20000,
                    '1ère secondaire' => 25000,
                    '2ème secondaire' => 25000,
                    '3ème secondaire' => 30000,
                    '4ème secondaire' => 30000,
                ],
            ],
            'Participation à l’Examen d’État' => [
                'description' => 'Tarif indicatif de démonstration pour la classe terminale; à confirmer auprès des autorités compétentes.',
                'periodicite' => 'unique',
                'montants' => [
                    '4ème secondaire' => 30000,
                ],
            ],
        ];

        DB::transaction(function () use ($frais): void {
            $annee = AnneeScolaire::query()
                ->where('statut', true)
                ->orderByDesc('date_debut')
                ->first();

            if ($annee === null) {
                $annee = AnneeScolaire::query()->firstOrCreate(
                    ['nom' => '2026-2027'],
                    [
                        'date_debut' => '2026-09-01',
                        'date_fin' => '2027-07-02',
                        'statut' => true,
                    ]
                );

                if (! $annee->statut) {
                    $annee->update(['statut' => true]);
                }
            }

            $nomsNiveaux = collect($frais)
                ->flatMap(fn (array $donnees): array => array_keys($donnees['montants']))
                ->unique()
                ->values();
            $niveaux = Niveau::query()
                ->whereIn('nom', $nomsNiveaux)
                ->get()
                ->keyBy('nom');

            foreach ($frais as $nom => $donnees) {
                $type = TypeFraisScolaire::query()->firstOrCreate(
                    ['nom' => $nom],
                    [
                        'description' => $donnees['description'],
                        'statut' => true,
                    ]
                );

                foreach ($donnees['montants'] as $nomNiveau => $montant) {
                    $niveau = $niveaux->get($nomNiveau);

                    if (! $niveau instanceof Niveau) {
                        throw new RuntimeException(
                            "Le niveau « {$nomNiveau} » doit être créé avant le seeder des frais scolaires."
                        );
                    }

                    TarifFraisScolaire::query()->firstOrCreate(
                        [
                            'type_frais_scolaire_id' => $type->id,
                            'niveau_id' => $niveau->id,
                            'annee_scolaire_id' => $annee->id,
                        ],
                        [
                            'montant' => $montant,
                            'devise' => 'CDF',
                            'periodicite' => $donnees['periodicite'],
                            'reference_officielle' => self::REFERENCE_DEMO,
                            'date_reference' => null,
                            'statut' => true,
                        ]
                    );
                }
            }
        });
    }
}
