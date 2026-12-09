<?php

namespace App\Http\Controllers;

use App\Models\PaiementFraisScolaire;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportCarnetRecuController extends Controller
{
    public function exporter(Request $request)
    {
        // Construire la requête des paiements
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

        // Récupérer tous les paiements filtrés, sans pagination
        $paiements = $requete
            ->latest('date_paiement')
            ->latest('id')
            ->get();

        // Créer le classeur Excel
        $spreadsheet = new Spreadsheet();

        /*
        |--------------------------------------------------------------------------
        | Feuille 1 : Récapitulatif des encaissements
        |--------------------------------------------------------------------------
        */

        $feuilleRecap = $spreadsheet->getActiveSheet();
        $feuilleRecap->setTitle('Recapitulatif');

        $feuilleRecap->setCellValue('A1', 'INSTITUT JIKAZE');
        $feuilleRecap->setCellValue('A2', 'Récapitulatif des encaissements par type de frais');

        $feuilleRecap->setCellValue('A4', 'Type de frais');
        $feuilleRecap->setCellValue('B4', 'Nombre de reçus');
        $feuilleRecap->setCellValue('C4', 'Total encaissé');

        // Calculer le récapitulatif à partir des paiements filtrés
        $groupes = $paiements->groupBy(function ($paiement) {
            return $paiement->tarifFraisScolaire->typeFraisScolaire->id;
        });

        $ligne = 5;

        foreach ($groupes as $groupe) {
            $premierPaiement = $groupe->first();

            $nomType = $premierPaiement
                ->tarifFraisScolaire
                ->typeFraisScolaire
                ->nom;

            $nombreRecus = $groupe->count();

            $total = $groupe->sum('montant_paye');

            $feuilleRecap->setCellValue('A' . $ligne, $nomType);
            $feuilleRecap->setCellValue('B' . $ligne, $nombreRecus);
            $feuilleRecap->setCellValue('C' . $ligne, (float) $total);

            $ligne++;
        }

        // Total général
        $feuilleRecap->setCellValue('A' . $ligne, 'TOTAL GÉNÉRAL');
        $feuilleRecap->setCellValue('B' . $ligne, $paiements->count());
        $feuilleRecap->setCellValue(
            'C' . $ligne,
            (float) $paiements->sum('montant_paye')
        );

        // Mise en forme du récapitulatif
        $feuilleRecap->mergeCells('A1:C1');
        $feuilleRecap->mergeCells('A2:C2');

        $feuilleRecap->getStyle('A1:C1')->getFont()
            ->setBold(true)->setSize(16);

        $feuilleRecap->getStyle('A2:C2')->getFont()
            ->setBold(true)->setSize(12);

        $feuilleRecap->getStyle('A4:C4')->getFont()->setBold(true);

        $feuilleRecap->getStyle('A4:C4')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9EAF7');

        $feuilleRecap->getStyle('A' . $ligne . ':C' . $ligne)
            ->getFont()->setBold(true);

        $feuilleRecap->getStyle('C5:C' . $ligne)
            ->getNumberFormat()->setFormatCode('#,##0.00');

        foreach (['A', 'B', 'C'] as $colonne) {
            $feuilleRecap->getColumnDimension($colonne)->setAutoSize(true);
        }

        /*
        |--------------------------------------------------------------------------
        | Feuille 2 : Détail des reçus
        |--------------------------------------------------------------------------
        */

        $feuilleDetail = $spreadsheet->createSheet();
        $feuilleDetail->setTitle('Detail des recus');

        $feuilleDetail->setCellValue('A1', 'INSTITUT JIKAZE');
        $feuilleDetail->setCellValue('A2', 'Registre détaillé des paiements scolaires');

        $entetes = [
            'Numéro du reçu',
            'Date de paiement',
            'Matricule',
            'Nom de l’élève',
            'Classe',
            'Niveau',
            'Année scolaire',
            'Type de frais',
            'Montant payé',
            'Devise',
            'Mode de paiement',
            'Référence transaction',
        ];

        $feuilleDetail->fromArray($entetes, null, 'A4');

        $ligne = 5;

        foreach ($paiements as $paiement) {
            $inscription = $paiement->inscription;
            $eleve = $inscription->eleve;
            $classe = $inscription->classe;
            $tarif = $paiement->tarifFraisScolaire;

            $nomEleve = trim(
                $eleve->nom . ' ' .
                $eleve->postnom . ' ' .
                $eleve->prenom
            );

            $feuilleDetail->fromArray([
                $paiement->numero_recu,
                $paiement->date_paiement->format('d/m/Y'),
                $eleve->matricule,
                $nomEleve,
                $classe->nom,
                $classe->niveau->nom,
                $inscription->anneeScolaire->nom,
                $tarif->typeFraisScolaire->nom,
                (float) $paiement->montant_paye,
                $paiement->devise,
                $paiement->mode_paiement,
                $paiement->reference_transaction,
            ], null, 'A' . $ligne);

            $ligne++;
        }

        // Mise en forme du détail
        $feuilleDetail->mergeCells('A1:L1');
        $feuilleDetail->mergeCells('A2:L2');

        $feuilleDetail->getStyle('A1:L1')->getFont()
            ->setBold(true)->setSize(16);

        $feuilleDetail->getStyle('A2:L2')->getFont()
            ->setBold(true)->setSize(12);

        $feuilleDetail->getStyle('A4:L4')->getFont()->setBold(true);

        $feuilleDetail->getStyle('A4:L4')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9EAF7');

        $feuilleDetail->getStyle('I5:I' . max(5, $ligne - 1))
            ->getNumberFormat()->setFormatCode('#,##0.00');

        foreach (range('A', 'L') as $colonne) {
            $feuilleDetail->getColumnDimension($colonne)->setAutoSize(true);
        }

        // Revenir sur la première feuille à l'ouverture du fichier
        $spreadsheet->setActiveSheetIndex(0);

        // Nom du fichier Excel
        $nomFichier = 'carnet_recus_' . date('Y-m-d_H-i-s') . '.xlsx';

        // Télécharger le fichier Excel
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $nomFichier, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
