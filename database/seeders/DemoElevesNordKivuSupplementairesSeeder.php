<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoElevesNordKivuSupplementairesSeeder extends Seeder
{
    private const NOMBRE_ELEVES = 370;

    private const PREMIER_NUMERO = 9;

    private const MATRICULE_PREFIX = 'DEMO-NK-2026-';

    /**
     * @var array<int, array{nom: string, postnom: string}>
     */
    private const FAMILLES = [
        ['nom' => 'KAMBALE', 'postnom' => 'MUMBERE'],
        ['nom' => 'KAVIRA', 'postnom' => 'MASIKA'],
        ['nom' => 'KASEREKA', 'postnom' => 'MUHINDO'],
        ['nom' => 'KATEMBO', 'postnom' => 'PALUKU'],
        ['nom' => 'MUMBERE', 'postnom' => 'KAHINDO'],
        ['nom' => 'MASIKA', 'postnom' => 'KAMBALE'],
        ['nom' => 'MUHINDO', 'postnom' => 'MBUSA'],
        ['nom' => 'KAHINDO', 'postnom' => 'KASEREKA'],
        ['nom' => 'PALUKU', 'postnom' => 'KYAVUGHO'],
        ['nom' => 'MBUSA', 'postnom' => 'MUSAVULI'],
        ['nom' => 'KYAVUGHO', 'postnom' => 'KAKULE'],
        ['nom' => 'KAKULE', 'postnom' => 'KANYERE'],
        ['nom' => 'MUSAVULI', 'postnom' => 'VYAKUNO'],
        ['nom' => 'KANYERE', 'postnom' => 'KAMBALE'],
        ['nom' => 'VYAKUNO', 'postnom' => 'KAVIRA'],
        ['nom' => 'KASWA', 'postnom' => 'MUMBERE'],
        ['nom' => 'MAKASI', 'postnom' => 'MUHINDO'],
        ['nom' => 'LUKOO', 'postnom' => 'KASEREKA'],
        ['nom' => 'KALWIRA', 'postnom' => 'KAHINDO'],
        ['nom' => 'MWIRYI', 'postnom' => 'KATEMBO'],
        ['nom' => 'MUSUBAO', 'postnom' => 'KASEREKA'],
        ['nom' => 'KAVWAHIRE', 'postnom' => 'MUMBERE'],
        ['nom' => 'MUTAHINGA', 'postnom' => 'KAHINDO'],
        ['nom' => 'BIRINDWA', 'postnom' => 'MUKARERE'],
        ['nom' => 'MUTIRI', 'postnom' => 'KAMBALE'],
        ['nom' => 'BULERE', 'postnom' => 'KAVIRA'],
        ['nom' => 'MWIRWA', 'postnom' => 'KASEREKA'],
        ['nom' => 'KASONGA', 'postnom' => 'MUMBERE'],
        ['nom' => 'MUKARERE', 'postnom' => 'MUHINDO'],
        ['nom' => 'NTAHOBARU', 'postnom' => 'PALUKU'],
        ['nom' => 'VYAMO', 'postnom' => 'MBUSA'],
        ['nom' => 'MWALIMU', 'postnom' => 'KASEREKA'],
        ['nom' => 'ISSA', 'postnom' => 'MUMBERE'],
        ['nom' => 'MUSA', 'postnom' => 'KATEMBO'],
        ['nom' => 'MUTUNGO', 'postnom' => 'KAHINDO'],
        ['nom' => 'BYAMUNGU', 'postnom' => 'MUMBERE'],
    ];

    /**
     * @var array<int, array{prenom: string, sexe: string}>
     */
    private const PRENOMS = [
        ['prenom' => 'Jean', 'sexe' => 'M'],
        ['prenom' => 'Noella', 'sexe' => 'F'],
        ['prenom' => 'Fabrice', 'sexe' => 'M'],
        ['prenom' => 'Solange', 'sexe' => 'F'],
        ['prenom' => 'Pascal', 'sexe' => 'M'],
        ['prenom' => 'Virginie', 'sexe' => 'F'],
        ['prenom' => 'Joel', 'sexe' => 'M'],
        ['prenom' => 'Lydie', 'sexe' => 'F'],
        ['prenom' => 'Sylvain', 'sexe' => 'M'],
        ['prenom' => 'Olive', 'sexe' => 'F'],
    ];

    /**
     * @var array<int, string>
     */
    private const LIEUX_NAISSANCE = [
        'Goma',
        'Beni',
        'Butembo',
        'Rutshuru',
        'Kiwanja',
        'Lubero',
        'Masisi',
        'Kitchanga',
        'Nyiragongo',
        'Kasindi',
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

        $classes = Classe::query()
            ->select('classes.*')
            ->join('niveaux', 'niveaux.id', '=', 'classes.niveau_id')
            ->leftJoin('options', 'options.id', '=', 'classes.option_id')
            ->where('classes.statut', true)
            ->where('niveaux.statut', true)
            ->where(function (Builder $query): void {
                $query->whereNull('classes.option_id')
                    ->orWhere('options.statut', true);
            })
            ->with(['niveau:id,nom,ordre', 'option:id,nom'])
            ->orderBy('niveaux.ordre')
            ->orderBy('options.nom')
            ->orderBy('classes.nom')
            ->orderBy('classes.id')
            ->get()
            ->values();

        if ($classes->isEmpty()) {
            throw new RuntimeException('Aucune classe active n’a été trouvée.');
        }

        $numeros = range(
            self::PREMIER_NUMERO,
            self::PREMIER_NUMERO + self::NOMBRE_ELEVES - 1
        );
        $matricules = array_map(
            fn (int $numero): string => $this->creerMatricule($numero),
            $numeros
        );
        $matriculesExistants = array_fill_keys(
            Eleve::query()
                ->whereIn('matricule', $matricules)
                ->pluck('matricule')
                ->all(),
            true
        );

        DB::transaction(function () use (
            $annee,
            $classes,
            $matricules,
            $matriculesExistants
        ): void {
            foreach ($matricules as $index => $matricule) {
                if (isset($matriculesExistants[$matricule])) {
                    continue;
                }

                $donnees = $this->creerDonneesEleve($index);
                $classe = $classes[$index % $classes->count()];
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
                $eleve->matricule = $matricule;

                if (! $eleve->save()) {
                    throw new RuntimeException(
                        'Impossible d’enregistrer l’élève démo '.$matricule.'.'
                    );
                }

                Inscription::create([
                    'eleve_id' => $eleve->id,
                    'classe_id' => $classe->id,
                    'annee_scolaire_id' => $annee->id,
                    'date_inscription' => now()->toDateString(),
                    'statut' => 'active',
                ]);
            }
        });
    }

    private function creerMatricule(int $numero): string
    {
        return self::MATRICULE_PREFIX.str_pad(
            (string) $numero,
            4,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * @return array{nom: string, postnom: string, prenom: string, date_naissance: string, lieu_naissance: string, sexe: string}
     */
    private function creerDonneesEleve(int $index): array
    {
        $famille = self::FAMILLES[
            intdiv($index, count(self::PRENOMS)) % count(self::FAMILLES)
        ];
        $prenom = self::PRENOMS[$index % count(self::PRENOMS)];
        $mois = ($index * 5 % 12) + 1;
        $jour = ($index * 11 % 27) + 1;

        return [
            'nom' => $famille['nom'],
            'postnom' => $famille['postnom'],
            'prenom' => $prenom['prenom'],
            'date_naissance' => sprintf(
                '%04d-%02d-%02d',
                2010 + ($index % 5),
                $mois,
                $jour
            ),
            'lieu_naissance' => self::LIEUX_NAISSANCE[$index % count(self::LIEUX_NAISSANCE)],
            'sexe' => $prenom['sexe'],
        ];
    }
}
