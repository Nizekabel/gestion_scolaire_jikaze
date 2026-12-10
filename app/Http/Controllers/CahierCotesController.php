<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Matiere;
use App\Services\CahierCotesService;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CahierCotesController extends Controller
{
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'annee_scolaire_id' => ['nullable', 'integer', 'exists:annee_scolaires,id'],
            'classe_id' => ['nullable', 'integer', 'exists:classes,id'],
            'matiere_id' => ['nullable', 'integer', 'exists:matieres,id'],
        ]);

        $annees = AnneeScolaire::query()
            ->orderByDesc('date_debut')
            ->get();
        $classes = Classe::query()
            ->with(['niveau.matieres', 'option.matieres'])
            ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('nom')
            ->get();

        $classeChoisie = isset($filtres['classe_id'])
            ? $classes->firstWhere('id', (int) $filtres['classe_id'])
            : null;

        if ($classeChoisie) {
            $matieres = collect();

            if ($classeChoisie->niveau) {
                $matieres = $matieres->merge($classeChoisie->niveau->matieres);
            }

            if ($classeChoisie->option) {
                $matieres = $matieres->merge($classeChoisie->option->matieres);
            }

            $matieres = $matieres->unique('id')->sortBy('nom')->values();
        } else {
            $matieres = Matiere::query()
                ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                    ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                        ->where('user_id', $request->user()->id)))
                ->orderBy('nom')
                ->get();
        }

        if ($request->user()->hasRole(UserRole::Teacher) && $classeChoisie) {
            $matieres = $matieres->filter(
                fn (Matiere $matiere): bool => $request->user()->estAffecteA(
                    $classeChoisie->id,
                    $matiere->id
                )
            )->values();
        }

        $anneeChoisie = isset($filtres['annee_scolaire_id'])
            ? $annees->firstWhere('id', (int) $filtres['annee_scolaire_id'])
            : null;
        $cahiers = collect();

        if ($anneeChoisie && $classeChoisie) {
            $cahiers = $matieres
                ->when(isset($filtres['matiere_id']), fn ($collection) => $collection
                    ->where('id', (int) $filtres['matiere_id']))
                ->values();
        }

        return view('cahiers_cotes.index', compact(
            'annees',
            'classes',
            'matieres',
            'cahiers',
            'anneeChoisie',
            'classeChoisie'
        ));
    }

    public function show(
        AnneeScolaire $annee,
        Classe $classe,
        Matiere $matiere,
        CahierCotesService $service
    ): View {
        $this->verifierAffectation($classe, $matiere);

        $cahier = $service->construire($annee, $classe, $matiere);

        return view('cahiers_cotes.show', compact(
            'annee',
            'classe',
            'matiere',
            'cahier'
        ));
    }

    public function exporter(
        AnneeScolaire $annee,
        Classe $classe,
        Matiere $matiere,
        CahierCotesService $service
    ): StreamedResponse {
        $this->verifierAffectation($classe, $matiere);

        $cahier = $service->construire($annee, $classe, $matiere);
        $colonnes = $this->colonnesExport($cahier, $matiere);
        $classeur = new Spreadsheet;
        $feuille = $classeur->getActiveSheet();
        $feuille->setTitle('Cahier de cotes');

        $derniereColonne = Coordinate::stringFromColumnIndex(
            $colonnes->count()
        );

        $feuille->mergeCells("A1:{$derniereColonne}1");
        $feuille->setCellValue('A1', 'INSTITUT JIKAZE — CAHIER DE CÔTES');
        $feuille->mergeCells("A2:{$derniereColonne}2");
        $feuille->setCellValue(
            'A2',
            "{$annee->nom} — {$classe->nom} — {$matiere->nom} — "
                .($matiere->conversion_sur_dix ? 'Conversion sur 10' : 'Sans conversion sur 10')
        );

        foreach ($colonnes as $index => $colonne) {
            $feuille->setCellValue([$index + 1, 4], $colonne['titre']);
        }

        foreach ($cahier['lignes'] as $index => $ligne) {
            $numeroLigne = $index + 5;

            foreach ($colonnes as $colonneIndex => $colonne) {
                $feuille->setCellValue(
                    [$colonneIndex + 1, $numeroLigne],
                    $this->valeurExport($colonne, $ligne)
                );
            }
        }

        $feuille->getStyle("A1:{$derniereColonne}4")->getFont()->setBold(true);
        $feuille->getStyle("A4:{$derniereColonne}4")->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setRGB('DCE6F1');

        for ($index = 1; $index <= $colonnes->count(); $index++) {
            $feuille->getColumnDimensionByColumn($index)->setAutoSize(true);
        }

        $nomFichier = sprintf(
            'cahier-cotes-%s-%s-%s.xlsx',
            str_replace(' ', '-', $annee->nom),
            str_replace(' ', '-', $classe->nom),
            str_replace(' ', '-', $matiere->code)
        );

        return response()->streamDownload(function () use ($classeur) {
            (new Xlsx($classeur))->save('php://output');
        }, $nomFichier, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function verifierAffectation(Classe $classe, Matiere $matiere): void
    {
        $matiereAuNiveau = $matiere->niveaux()
            ->where('niveaux.id', $classe->niveau_id)
            ->exists();
        $matiereDansOption = $classe->option_id
            && $matiere->options()
                ->where('options.id', $classe->option_id)
                ->exists();

        abort_unless($matiereAuNiveau || $matiereDansOption, 404);

        abort_unless(
            ! request()->user()->hasRole(UserRole::Teacher)
                || request()->user()->estAffecteA($classe->id, $matiere->id),
            404
        );
    }

    private function colonnesExport(array $cahier, Matiere $matiere): Collection
    {
        $colonnes = collect([
            ['type' => 'numero', 'titre' => 'N°'],
            ['type' => 'matricule', 'titre' => 'Matricule'],
            ['type' => 'nom', 'titre' => 'Nom complet'],
        ]);

        foreach ([1, 2] as $numero) {
            $this->ajouterColonnesPeriode($colonnes, $cahier, $numero, $matiere);
        }

        $this->ajouterColonnesExamen($colonnes, $cahier, 1, $matiere);
        $colonnes->push([
            'type' => 'semestre',
            'numero' => 1,
            'titre' => 'Total semestre 1',
        ]);

        foreach ([3, 4] as $numero) {
            $this->ajouterColonnesPeriode($colonnes, $cahier, $numero, $matiere);
        }

        $this->ajouterColonnesExamen($colonnes, $cahier, 2, $matiere);
        $colonnes->push([
            'type' => 'semestre',
            'numero' => 2,
            'titre' => 'Total semestre 2',
        ]);

        $colonnes->push([
            'type' => 'annuel',
            'titre' => 'Total annuel',
        ]);

        return $colonnes;
    }

    private function ajouterColonnesPeriode(
        Collection $colonnes,
        array $cahier,
        int $numero,
        Matiere $matiere
    ): void {
        foreach ($cahier['evaluationsParPeriode'][$numero] as $evaluation) {
            $colonnes->push([
                'type' => 'note',
                'evaluation_id' => $evaluation->id,
                'titre' => "Période {$numero} — {$evaluation->type} : {$evaluation->titre} / {$evaluation->bareme}",
            ]);
        }

        $colonnes->push([
            'type' => 'total',
            'groupe' => 'totauxPeriode',
            'numero' => $numero,
            'titre' => "Total période {$numero}".($matiere->conversion_sur_dix ? ' / 10' : ' / barème total'),
        ]);
    }

    private function ajouterColonnesExamen(
        Collection $colonnes,
        array $cahier,
        int $semestre,
        Matiere $matiere
    ): void {
        foreach ($cahier['examensParSemestre'][$semestre] as $evaluation) {
            $colonnes->push([
                'type' => 'note',
                'evaluation_id' => $evaluation->id,
                'titre' => "Examen semestre {$semestre} — {$evaluation->titre} / {$evaluation->bareme}",
            ]);
        }

        $colonnes->push([
            'type' => 'total',
            'groupe' => 'totauxExamen',
            'numero' => $semestre,
            'titre' => "Total examen semestre {$semestre}".($matiere->conversion_sur_dix ? ' / 10' : ' / barème total'),
        ]);
    }

    private function valeurExport(array $colonne, array $ligne): string|int|float|null
    {
        return match ($colonne['type']) {
            'numero' => $ligne['numero'],
            'matricule' => $ligne['inscription']->eleve->matricule,
            'nom' => $ligne['nomComplet'],
            'note' => $ligne['notes'][$colonne['evaluation_id']] ?? null,
            'total' => $this->valeurEtStatutExport(
                $ligne[$colonne['groupe']][$colonne['numero']]
            ),
            'semestre' => $this->valeurEtStatutExport(
                $ligne['totauxSemestre'][$colonne['numero']]
            ),
            'annuel' => $this->valeurEtStatutExport($ligne['totalAnnuel']),
        };
    }

    private function valeurEtStatutExport(array $total): string|float|null
    {
        if ($total['valeur'] === null) {
            return null;
        }

        $valeur = number_format($total['valeur'], 2, '.', '');

        if ($total['maximum'] !== null) {
            $valeur .= ' / '.number_format($total['maximum'], 2, '.', '');
        }

        return $total['complet']
            ? $valeur
            : $valeur.' (provisoire)';
    }
}
