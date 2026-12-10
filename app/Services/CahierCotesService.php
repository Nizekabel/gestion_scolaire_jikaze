<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Matiere;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CahierCotesService
{
    public function construire(
        AnneeScolaire $annee,
        Classe $classe,
        Matiere $matiere
    ): array {
        $inscriptions = Inscription::query()
            ->with('eleve')
            ->where('annee_scolaire_id', $annee->id)
            ->where('classe_id', $classe->id)
            ->where('statut', 'active')
            ->orderBy('id')
            ->get();

        $evaluations = Evaluation::query()
            ->with([
                'periodeScolaire',
                'notes' => fn ($query) => $query->whereIn(
                    'inscription_id',
                    $inscriptions->modelKeys()
                ),
            ])
            ->where('classe_id', $classe->id)
            ->where('matiere_id', $matiere->id)
            ->where('statut', true)
            ->whereHas('periodeScolaire', fn ($query) => $query
                ->where('annee_scolaire_id', $annee->id))
            ->orderBy('periode_scolaire_id')
            ->orderBy('date_evaluation')
            ->orderBy('id')
            ->get();
        $this->indexerNotesParInscription($evaluations);

        $groupes = $this->grouperEvaluations($evaluations);
        $evaluationsParPeriode = $groupes['evaluationsParPeriode'];
        $examensParSemestre = $groupes['examensParSemestre'];

        $lignes = $inscriptions->map(function (Inscription $inscription, int $index) use (
            $evaluationsParPeriode,
            $examensParSemestre,
            $matiere
        ): array {
            return array_merge([
                'numero' => $index + 1,
                'inscription' => $inscription,
                'nomComplet' => trim(implode(' ', array_filter([
                    $inscription->eleve->nom,
                    $inscription->eleve->postnom,
                    $inscription->eleve->prenom,
                ]))),
            ], $this->calculerResultatsMatiere(
                $inscription,
                $matiere,
                $evaluationsParPeriode,
                $examensParSemestre
            ));
        });

        return [
            'evaluationsParPeriode' => $evaluationsParPeriode,
            'examensParSemestre' => $examensParSemestre,
            'lignes' => $lignes,
        ];
    }

    /**
     * @param  Collection<int, Matiere>  $matieres
     * @return Collection<int, array{
     *     numero: int,
     *     inscription: Inscription,
     *     nomComplet: string,
     *     matieres: Collection,
     *     totauxPeriode: array<int, array>,
     *     totauxExamen: array<int, array>,
     *     totauxSemestre: array<int, array>,
     *     totalAnnuel: array,
     *     pourcentageAnnuel: ?float,
     *     rang: ?int
     * }>
     */
    public function construireBulletins(
        AnneeScolaire $annee,
        Classe $classe,
        Collection $matieres
    ): Collection {
        $inscriptions = Inscription::query()
            ->with('eleve')
            ->where('annee_scolaire_id', $annee->id)
            ->where('classe_id', $classe->id)
            ->where('statut', 'active')
            ->orderBy('id')
            ->get();

        $evaluations = Evaluation::query()
            ->with([
                'periodeScolaire',
                'notes' => fn ($query) => $query->whereIn(
                    'inscription_id',
                    $inscriptions->modelKeys()
                ),
            ])
            ->where('classe_id', $classe->id)
            ->whereIn(
                'matiere_id',
                $matieres->map(fn (Matiere $matiere): int => (int) $matiere->id)->all()
            )
            ->where('statut', true)
            ->whereHas('periodeScolaire', fn ($query) => $query
                ->where('annee_scolaire_id', $annee->id))
            ->orderBy('periode_scolaire_id')
            ->orderBy('date_evaluation')
            ->orderBy('id')
            ->get();
        $this->indexerNotesParInscription($evaluations);

        $groupesParMatiere = $evaluations
            ->groupBy('matiere_id')
            ->map(fn (Collection $evaluationsDeMatiere): array => $this->grouperEvaluations(
                $evaluationsDeMatiere
            ));

        $bulletins = $inscriptions->map(function (
            Inscription $inscription,
            int $index
        ) use ($matieres, $groupesParMatiere): array {
            $resultatsMatieres = $matieres->map(function (Matiere $matiere) use (
                $inscription,
                $groupesParMatiere
            ): array {
                $groupes = $groupesParMatiere->get($matiere->id)
                    ?? $this->grouperEvaluations(collect());
                $resultats = $this->calculerResultatsMatiere(
                    $inscription,
                    $matiere,
                    $groupes['evaluationsParPeriode'],
                    $groupes['examensParSemestre']
                );
                unset($resultats['notes']);

                return array_merge(['matiere' => $matiere], $resultats);
            });

            $totauxPeriode = [];
            $totauxExamen = [];

            foreach ([1, 2, 3, 4] as $numero) {
                $totauxPeriode[$numero] = $this->calculerSomme(
                    $resultatsMatieres
                        ->map(fn (array $resultat): array => $resultat['totauxPeriode'][$numero])
                        ->all()
                );
            }

            foreach ([1, 2] as $semestre) {
                $totauxExamen[$semestre] = $this->calculerSomme(
                    $resultatsMatieres
                        ->map(fn (array $resultat): array => $resultat['totauxExamen'][$semestre])
                        ->all()
                );
            }

            $totauxSemestre = [
                1 => $this->calculerSomme([
                    $totauxPeriode[1],
                    $totauxPeriode[2],
                    $totauxExamen[1],
                ]),
                2 => $this->calculerSomme([
                    $totauxPeriode[3],
                    $totauxPeriode[4],
                    $totauxExamen[2],
                ]),
            ];
            $totalAnnuel = $this->calculerSomme(array_values($totauxSemestre));

            return [
                'numero' => $index + 1,
                'inscription' => $inscription,
                'nomComplet' => trim(implode(' ', array_filter([
                    $inscription->eleve->nom,
                    $inscription->eleve->postnom,
                    $inscription->eleve->prenom,
                ]))),
                'matieres' => $resultatsMatieres,
                'totauxPeriode' => $totauxPeriode,
                'totauxExamen' => $totauxExamen,
                'totauxSemestre' => $totauxSemestre,
                'totalAnnuel' => $totalAnnuel,
                'pourcentageAnnuel' => $this->calculerPourcentage($totalAnnuel),
                'rang' => null,
            ];
        });

        return $this->attribuerRangs($bulletins);
    }

    /**
     * @param  Collection<int, Evaluation>  $evaluations
     * @return array{
     *     evaluationsParPeriode: array<int, array<int, Evaluation>>,
     *     examensParSemestre: array<int, array<int, Evaluation>>
     * }
     */
    private function grouperEvaluations(Collection $evaluations): array
    {
        $evaluationsParPeriode = array_fill(1, 4, []);
        $examensParSemestre = [1 => [], 2 => []];

        foreach ($evaluations as $evaluation) {
            $numeroPeriode = (int) $evaluation->periodeScolaire->numero;
            $semestre = (int) $evaluation->periodeScolaire->semestre;

            if (Str::lower(trim($evaluation->type)) === 'examen') {
                if (array_key_exists($semestre, $examensParSemestre)) {
                    $examensParSemestre[$semestre][] = $evaluation;
                }
            } elseif (array_key_exists($numeroPeriode, $evaluationsParPeriode)) {
                $evaluationsParPeriode[$numeroPeriode][] = $evaluation;
            }
        }

        return compact('evaluationsParPeriode', 'examensParSemestre');
    }

    /**
     * @param  array<int, array<int, Evaluation>>  $evaluationsParPeriode
     * @param  array<int, array<int, Evaluation>>  $examensParSemestre
     * @return array{
     *     notes: array<int, string|null>,
     *     totauxPeriode: array<int, array>,
     *     totauxExamen: array<int, array>,
     *     totauxSemestre: array<int, array>,
     *     totalAnnuel: array
     * }
     */
    private function calculerResultatsMatiere(
        Inscription $inscription,
        Matiere $matiere,
        array $evaluationsParPeriode,
        array $examensParSemestre
    ): array {
        $notes = [];
        $totauxPeriode = [];
        $totauxExamen = [];

        foreach ($evaluationsParPeriode as $numero => $evaluationsDePeriode) {
            foreach ($evaluationsDePeriode as $evaluation) {
                $note = $evaluation->notes->get($inscription->id);
                $notes[$evaluation->id] = $note?->note;
            }

            $totauxPeriode[$numero] = $this->calculerGroupe(
                $evaluationsDePeriode,
                $inscription->id,
                $matiere->conversion_sur_dix
            );
        }

        foreach ($examensParSemestre as $semestre => $examens) {
            foreach ($examens as $evaluation) {
                $note = $evaluation->notes->get($inscription->id);
                $notes[$evaluation->id] = $note?->note;
            }

            $totauxExamen[$semestre] = $this->calculerGroupe(
                $examens,
                $inscription->id,
                $matiere->conversion_sur_dix
            );
        }

        $totauxSemestre = [
            1 => $this->calculerSomme([
                $totauxPeriode[1],
                $totauxPeriode[2],
                $totauxExamen[1],
            ]),
            2 => $this->calculerSomme([
                $totauxPeriode[3],
                $totauxPeriode[4],
                $totauxExamen[2],
            ]),
        ];
        $totalAnnuel = $this->calculerSomme(array_values($totauxSemestre));

        return [
            'notes' => $notes,
            'totauxPeriode' => $totauxPeriode,
            'totauxExamen' => $totauxExamen,
            'totauxSemestre' => $totauxSemestre,
            'totalAnnuel' => $totalAnnuel,
        ];
    }

    private function calculerPourcentage(array $total): ?float
    {
        if (
            $total['valeur'] === null
            || $total['maximum'] === null
            || $total['maximum'] <= 0
        ) {
            return null;
        }

        return round(($total['valeur'] / $total['maximum']) * 100, 2);
    }

    private function indexerNotesParInscription(Collection $evaluations): void
    {
        foreach ($evaluations as $evaluation) {
            $evaluation->setRelation(
                'notes',
                $evaluation->notes->keyBy('inscription_id')
            );
        }
    }

    /**
     * @param  Collection<int, array>  $bulletins
     * @return Collection<int, array>
     */
    private function attribuerRangs(Collection $bulletins): Collection
    {
        $bulletinsClasses = $bulletins
            ->filter(fn (array $bulletin): bool => $bulletin['pourcentageAnnuel'] !== null)
            ->sortByDesc('pourcentageAnnuel')
            ->values();
        $rangs = [];
        $rang = 0;
        $position = 0;
        $pourcentagePrecedent = null;

        foreach ($bulletinsClasses as $bulletin) {
            $position++;

            if ($bulletin['pourcentageAnnuel'] !== $pourcentagePrecedent) {
                $rang = $position;
            }

            $rangs[$bulletin['inscription']->id] = $rang;
            $pourcentagePrecedent = $bulletin['pourcentageAnnuel'];
        }

        return $bulletins
            ->map(function (array $bulletin) use ($rangs): array {
                $bulletin['rang'] = $rangs[$bulletin['inscription']->id] ?? null;

                return $bulletin;
            })
            ->values();
    }

    private function calculerGroupe(
        array $evaluations,
        int $inscriptionId,
        bool $conversionSurDix
    ): array {
        $baremeTotal = 0.0;
        $baremeNote = 0.0;
        $totalObtenu = 0.0;
        $nombreNotes = 0;

        foreach ($evaluations as $evaluation) {
            $bareme = (float) $evaluation->bareme;
            $baremeTotal += $bareme;

            $note = $evaluation->notes->get($inscriptionId);

            if ($note === null) {
                continue;
            }

            $nombreNotes++;
            $baremeNote += $bareme;
            $totalObtenu += (float) $note->note;
        }

        $nombreEvaluations = count($evaluations);
        $aDesEvaluations = $nombreEvaluations > 0;
        $valeur = null;

        if ($nombreNotes > 0) {
            $valeur = $conversionSurDix
                ? round(($totalObtenu / $baremeNote) * 10, 2)
                : round($totalObtenu, 2);
        }

        return [
            'valeur' => $valeur,
            'maximum' => $aDesEvaluations
                ? ($conversionSurDix ? 10.0 : round($baremeTotal, 2))
                : null,
            'complet' => $aDesEvaluations && $nombreNotes === $nombreEvaluations,
            'aEvaluations' => $aDesEvaluations,
        ];
    }

    private function calculerSomme(array $groupes): array
    {
        $groupesAvecEvaluations = array_filter(
            $groupes,
            fn (array $groupe) => $groupe['aEvaluations']
        );

        $valeursConnues = array_filter(
            array_column($groupesAvecEvaluations, 'valeur'),
            fn ($valeur) => $valeur !== null
        );

        $aDesEvaluations = count($groupesAvecEvaluations) > 0;

        return [
            'valeur' => count($valeursConnues) > 0
                ? round(array_sum($valeursConnues), 2)
                : null,
            'maximum' => $aDesEvaluations
                ? round(array_sum(array_column($groupesAvecEvaluations, 'maximum')), 2)
                : null,
            'complet' => $aDesEvaluations
                && count(array_filter(
                    $groupesAvecEvaluations,
                    fn (array $groupe) => ! $groupe['complet']
                )) === 0,
            'aEvaluations' => $aDesEvaluations,
        ];
    }
}
