<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Note;
use App\Models\Option;
use App\Models\PeriodeScolaire;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoPeriodesEvaluationsNotesSeeder extends Seeder
{
    private const ANNEE_SCOLAIRE = '2026-2027';

    private const MATRICULE_PREFIXES = [
        'DEMO-NK-2026-%',
        'JIK-2026-%',
    ];

    /**
     * @var array<int, array{semestre: int, nom: string, date_debut: string, date_fin: string}>
     */
    private const PERIODES = [
        1 => [
            'semestre' => 1,
            'nom' => '1ère période',
            'date_debut' => '2026-09-01',
            'date_fin' => '2026-11-04',
        ],
        2 => [
            'semestre' => 1,
            'nom' => '2ème période',
            'date_debut' => '2026-11-09',
            'date_fin' => '2027-02-17',
        ],
        3 => [
            'semestre' => 2,
            'nom' => '3ème période',
            'date_debut' => '2027-02-22',
            'date_fin' => '2027-04-24',
        ],
        4 => [
            'semestre' => 2,
            'nom' => '4ème période',
            'date_debut' => '2027-04-26',
            'date_fin' => '2027-07-02',
        ],
    ];

    /**
     * @var array<int, array{periode: int, titre: string, type: string, date: string}>
     */
    private const EVALUATIONS = [
        [
            'periode' => 1,
            'titre' => '[DEMO] Interrogation - Période I',
            'type' => 'Interrogation',
            'date' => '2026-10-20',
        ],
        [
            'periode' => 2,
            'titre' => '[DEMO] Devoir - Période II',
            'type' => 'Devoir',
            'date' => '2026-12-15',
        ],
        [
            'periode' => 2,
            'titre' => '[DEMO] Examen du premier semestre',
            'type' => 'Examen',
            'date' => '2027-02-09',
        ],
        [
            'periode' => 3,
            'titre' => '[DEMO] Interrogation - Période III',
            'type' => 'Interrogation',
            'date' => '2027-03-15',
        ],
        [
            'periode' => 4,
            'titre' => '[DEMO] Devoir - Période IV',
            'type' => 'Devoir',
            'date' => '2027-05-10',
        ],
        [
            'periode' => 4,
            'titre' => '[DEMO] Examen du deuxième semestre',
            'type' => 'Examen',
            'date' => '2027-05-24',
        ],
    ];

    public function run(): void
    {
        $annee = AnneeScolaire::query()
            ->where('nom', self::ANNEE_SCOLAIRE)
            ->where('statut', true)
            ->first();

        if ($annee === null) {
            throw new RuntimeException(
                'L’année scolaire active 2026-2027 est introuvable.'
            );
        }

        if (
            $annee->date_debut->toDateString() !== '2026-09-01'
            || $annee->date_fin->toDateString() !== '2027-07-02'
        ) {
            throw new RuntimeException(
                'Les dates de l’année scolaire 2026-2027 ne correspondent pas au calendrier officiel.'
            );
        }

        $classes = Classe::query()
            ->where('statut', true)
            ->whereHas('niveau', function (Builder $query): void {
                $query->where('statut', true);
            })
            ->where(function (Builder $query): void {
                $query->whereNull('option_id')
                    ->orWhereHas('option', function (Builder $optionQuery): void {
                        $optionQuery->where('statut', true);
                    });
            })
            ->with(['niveau:id', 'option:id'])
            ->orderBy('niveau_id')
            ->orderBy('option_id')
            ->orderBy('id')
            ->get();

        $matieres = Matiere::query()
            ->where('statut', true)
            ->with(['niveaux:id', 'options:id'])
            ->get();

        DB::transaction(function () use ($annee, $classes, $matieres): void {
            $periodes = $this->mettreAJourPeriodes($annee);

            $this->reclasserEvaluationsNonNotees($annee, $periodes);

            foreach ($classes as $classe) {
                $inscriptions = $this->inscriptionsDemo($annee, $classe);

                if ($inscriptions->isEmpty()) {
                    continue;
                }

                foreach ($this->matieresDeClasse($matieres, $classe) as $matiere) {
                    foreach (self::EVALUATIONS as $index => $configuration) {
                        $evaluation = $this->creerEvaluation(
                            $classe,
                            $matiere,
                            $periodes[$configuration['periode']],
                            $configuration
                        );

                        $this->ajouterNotesDemo(
                            $evaluation,
                            $inscriptions,
                            $matiere,
                            $index
                        );
                    }
                }
            }
        });
    }

    /**
     * @return array<int, PeriodeScolaire>
     */
    private function mettreAJourPeriodes(AnneeScolaire $annee): array
    {
        $periodes = [];

        foreach (self::PERIODES as $numero => $configuration) {
            $periode = PeriodeScolaire::query()->firstOrNew([
                'annee_scolaire_id' => $annee->id,
                'numero' => $numero,
            ]);
            $periode->fill([
                ...$configuration,
                'statut' => true,
            ]);

            if ($periode->isDirty()) {
                $periode->save();
            }

            $periodes[$numero] = $periode;
        }

        return $periodes;
    }

    /**
     * @param  array<int, PeriodeScolaire>  $periodes
     */
    private function reclasserEvaluationsNonNotees(
        AnneeScolaire $annee,
        array $periodes
    ): void {
        $evaluations = Evaluation::query()
            ->withCount('notes')
            ->whereHas('periodeScolaire', function (Builder $query) use ($annee): void {
                $query->where('annee_scolaire_id', $annee->id);
            })
            ->get();

        foreach ($evaluations as $evaluation) {
            $dateEvaluation = $evaluation->date_evaluation->toDateString();
            $periodeCorrespondante = collect($periodes)->first(
                fn (PeriodeScolaire $periode): bool => $dateEvaluation >= $periode->date_debut->toDateString()
                    && $dateEvaluation <= $periode->date_fin->toDateString()
            );

            if (
                $periodeCorrespondante !== null
                && (int) $periodeCorrespondante->id !== (int) $evaluation->periode_scolaire_id
                && (int) $evaluation->notes_count === 0
            ) {
                $evaluation->periode_scolaire_id = $periodeCorrespondante->id;
                $evaluation->save();
            }
        }
    }

    /**
     * @param  Collection<int, Matiere>  $matieres
     * @return Collection<int, Matiere>
     */
    private function matieresDeClasse(Collection $matieres, Classe $classe): Collection
    {
        return $matieres
            ->filter(function (Matiere $matiere) use ($classe): bool {
                $affecteeAuNiveau = $matiere->niveaux->contains(
                    fn (Niveau $niveau): bool => (int) $niveau->id === (int) $classe->niveau_id
                );
                $affecteeAOption = $classe->option_id !== null
                    && $matiere->options->contains(
                        fn (Option $option): bool => (int) $option->id === (int) $classe->option_id
                    );

                return $affecteeAuNiveau || $affecteeAOption;
            })
            ->values();
    }

    /**
     * @return Collection<int, Inscription>
     */
    private function inscriptionsDemo(
        AnneeScolaire $annee,
        Classe $classe
    ): Collection {
        return Inscription::query()
            ->where('annee_scolaire_id', $annee->id)
            ->where('classe_id', $classe->id)
            ->where('statut', 'active')
            ->whereHas('eleve', function (Builder $query): void {
                $query->where(function (Builder $matricules): void {
                    foreach (self::MATRICULE_PREFIXES as $prefix) {
                        $matricules->orWhere('matricule', 'like', $prefix);
                    }
                });
            })
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array{periode: int, titre: string, type: string, date: string}  $configuration
     */
    private function creerEvaluation(
        Classe $classe,
        Matiere $matiere,
        PeriodeScolaire $periode,
        array $configuration
    ): Evaluation {
        return Evaluation::query()->firstOrCreate(
            [
                'periode_scolaire_id' => $periode->id,
                'classe_id' => $classe->id,
                'matiere_id' => $matiere->id,
                'titre' => $configuration['titre'],
            ],
            [
                'type' => $configuration['type'],
                'date_evaluation' => $configuration['date'],
                'bareme' => 20,
                'coefficient' => 1,
                'statut' => true,
            ]
        );
    }

    /**
     * @param  Collection<int, Inscription>  $inscriptions
     */
    private function ajouterNotesDemo(
        Evaluation $evaluation,
        Collection $inscriptions,
        Matiere $matiere,
        int $indexEvaluation
    ): void {
        $inscriptionIds = $inscriptions
            ->pluck('id')
            ->map(fn (int|string $id): int => (int) $id)
            ->all();
        $notesExistantes = Note::query()
            ->where('evaluation_id', $evaluation->id)
            ->whereIn('inscription_id', $inscriptionIds)
            ->pluck('inscription_id')
            ->map(fn (int|string $id): int => (int) $id)
            ->all();
        $notesExistantes = array_fill_keys($notesExistantes, true);
        $dateCreation = now();
        $notes = [];

        foreach ($inscriptions as $inscription) {
            if (isset($notesExistantes[(int) $inscription->id])) {
                continue;
            }

            $notes[] = [
                'evaluation_id' => $evaluation->id,
                'inscription_id' => $inscription->id,
                'note' => 8 + (($inscription->id + $matiere->id + ($indexEvaluation * 3)) % 13),
                'observation' => 'Note fictive de démonstration',
                'created_at' => $dateCreation,
                'updated_at' => $dateCreation,
            ];
        }

        if ($notes !== []) {
            Note::query()->insert($notes);
        }
    }
}
