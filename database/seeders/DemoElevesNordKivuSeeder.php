<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoElevesNordKivuSeeder extends Seeder
{
    private const CLASSE_NOM = '7ème EB A';

    /**
     * @var array<int, array{matricule: string, nom: string, postnom: string, prenom: string, date_naissance: string, lieu_naissance: string, sexe: string}>
     */
    private const ELEVES = [
        [
            'matricule' => 'DEMO-NK-2026-0001',
            'nom' => 'KAMBALE',
            'postnom' => 'MUMBERE',
            'prenom' => 'Amani',
            'date_naissance' => '2012-03-14',
            'lieu_naissance' => 'Kiwanja',
            'sexe' => 'M',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0002',
            'nom' => 'KAVIRA',
            'postnom' => 'MASIKA',
            'prenom' => 'Grace',
            'date_naissance' => '2013-01-22',
            'lieu_naissance' => 'Rutshuru',
            'sexe' => 'F',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0003',
            'nom' => 'KASEREKA',
            'postnom' => 'MUHINDO',
            'prenom' => 'Patrick',
            'date_naissance' => '2011-11-08',
            'lieu_naissance' => 'Beni',
            'sexe' => 'M',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0004',
            'nom' => 'KATEMBO',
            'postnom' => 'PALUKU',
            'prenom' => 'Esther',
            'date_naissance' => '2012-07-19',
            'lieu_naissance' => 'Butembo',
            'sexe' => 'F',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0005',
            'nom' => 'MUMBERE',
            'postnom' => 'KAHINDO',
            'prenom' => 'Daniel',
            'date_naissance' => '2011-05-03',
            'lieu_naissance' => 'Goma',
            'sexe' => 'M',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0006',
            'nom' => 'MASIKA',
            'postnom' => 'KAMBALE',
            'prenom' => 'Chantal',
            'date_naissance' => '2013-09-11',
            'lieu_naissance' => 'Rutshuru',
            'sexe' => 'F',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0007',
            'nom' => 'MUHINDO',
            'postnom' => 'MBUSA',
            'prenom' => 'Emmanuel',
            'date_naissance' => '2012-12-02',
            'lieu_naissance' => 'Beni',
            'sexe' => 'M',
        ],
        [
            'matricule' => 'DEMO-NK-2026-0008',
            'nom' => 'KAHINDO',
            'postnom' => 'KASEREKA',
            'prenom' => 'Nadine',
            'date_naissance' => '2013-04-27',
            'lieu_naissance' => 'Kiwanja',
            'sexe' => 'F',
        ],
    ];

    public function run(): void
    {
        $annee = AnneeScolaire::query()
            ->where('statut', true)
            ->orderByDesc('date_debut')
            ->first();

        if ($annee === null) {
            throw new RuntimeException('Aucune année scolaire active n’a été trouvée.');
        }

        $classe = Classe::query()
            ->where('nom', self::CLASSE_NOM)
            ->where('statut', true)
            ->first();

        if ($classe === null) {
            throw new RuntimeException(
                'La classe active « '.self::CLASSE_NOM.' » est introuvable.'
            );
        }

        DB::transaction(function () use ($annee, $classe): void {
            foreach (self::ELEVES as $donnees) {
                if (Eleve::query()->where('matricule', $donnees['matricule'])->exists()) {
                    continue;
                }

                $eleve = new Eleve([
                    'nom' => $donnees['nom'],
                    'postnom' => $donnees['postnom'],
                    'prenom' => $donnees['prenom'],
                    'date_naissance' => $donnees['date_naissance'],
                    'lieu_naissance' => $donnees['lieu_naissance'],
                    'sexe' => $donnees['sexe'],
                    'classe_id' => $classe->id,
                    'statut' => true,
                ]);
                $eleve->matricule = $donnees['matricule'];
                $eleve->save();

                Inscription::create([
                    'eleve_id' => $eleve->id,
                    'classe_id' => $classe->id,
                    'annee_scolaire_id' => $annee->id,
                    'date_inscription' => $annee->date_debut->toDateString(),
                    'statut' => 'active',
                ]);
            }
        });
    }
}
