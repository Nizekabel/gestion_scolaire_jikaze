<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Option;
use Illuminate\Database\Seeder;
use RuntimeException;

class MatiereSeeder extends Seeder
{
    public function run(): void
    {
        $nomsNiveaux = [
            '7ème EB',
            '8ème EB',
            '1ère secondaire',
            '2ème secondaire',
            '3ème secondaire',
            '4ème secondaire',
        ];

        /** @var list<array{code: string, nom: string, description: string, options: list<string>, niveaux?: list<string>}> $matieres */
        $matieres = [
            [
                'code' => 'FRA-RDC',
                'nom' => 'Français',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'ANG-RDC',
                'nom' => 'Anglais',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'KIS-RDC',
                'nom' => 'Kiswahili',
                'description' => 'Langue nationale proposée comme matière de démonstration.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'MAT-RDC',
                'nom' => 'Mathématiques',
                'description' => 'Matière de démonstration pour les options scientifiques.',
                'options' => ['Sciences', 'Latin-Mathématique'],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'ECM-RDC',
                'nom' => 'Éducation civique et morale',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'HIS-RDC',
                'nom' => 'Histoire',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'GEO-RDC',
                'nom' => 'Géographie',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'SVT-RDC',
                'nom' => 'Sciences de la vie et de la Terre',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'INF-RDC',
                'nom' => 'Informatique',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'REL-RDC',
                'nom' => 'Éducation religieuse',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'TEC-RDC',
                'nom' => 'Technologie',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'PHY-RDC',
                'nom' => 'Physique',
                'description' => 'Matière de démonstration pour les options scientifiques.',
                'options' => ['Sciences', 'Latin-Mathématique'],
            ],
            [
                'code' => 'CHI-RDC',
                'nom' => 'Chimie',
                'description' => 'Matière de démonstration pour l’option scientifique.',
                'options' => ['Sciences'],
            ],
            [
                'code' => 'BIO-RDC',
                'nom' => 'Biologie',
                'description' => 'Matière de démonstration pour l’option scientifique.',
                'options' => ['Sciences'],
            ],
            [
                'code' => 'LAT-RDC',
                'nom' => 'Latin',
                'description' => 'Matière de démonstration pour les options littéraires.',
                'options' => ['Latin-Philosophie', 'Latin-Grec', 'Latin-Mathématique'],
            ],
            [
                'code' => 'PHI-RDC',
                'nom' => 'Philosophie',
                'description' => 'Matière de démonstration pour les options littéraires.',
                'options' => ['Latin-Philosophie', 'Latin-Grec'],
            ],
            [
                'code' => 'GRE-RDC',
                'nom' => 'Grec',
                'description' => 'Matière de démonstration pour l’option Latin-Grec.',
                'options' => ['Latin-Grec'],
            ],
            [
                'code' => 'PED-RDC',
                'nom' => 'Pédagogie générale',
                'description' => 'Matière de démonstration pour l’option Pédagogie générale.',
                'options' => ['Pédagogie générale'],
            ],
            [
                'code' => 'PSY-RDC',
                'nom' => 'Psychopédagogie',
                'description' => 'Matière de démonstration pour les options pédagogiques.',
                'options' => ['Pédagogie générale', 'Pédagogie maternelle'],
            ],
            [
                'code' => 'DID-RDC',
                'nom' => 'Didactique générale',
                'description' => 'Matière de démonstration pour l’option Pédagogie générale.',
                'options' => ['Pédagogie générale'],
            ],
            [
                'code' => 'PRA-RDC',
                'nom' => 'Pratique professionnelle',
                'description' => 'Matière de démonstration pour l’option Pédagogie générale.',
                'options' => ['Pédagogie générale'],
            ],
            [
                'code' => 'EPS-RDC',
                'nom' => 'Éducation physique et sportive',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'ANA-RDC',
                'nom' => 'Anatomie et physiologie',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
            ],
            [
                'code' => 'DID-EPS',
                'nom' => 'Didactique de l’éducation physique',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
            ],
            [
                'code' => 'PRE-RDC',
                'nom' => 'Pédagogie préscolaire',
                'description' => 'Matière de démonstration pour l’option Pédagogie maternelle.',
                'options' => ['Pédagogie maternelle'],
            ],
            [
                'code' => 'ENF-RDC',
                'nom' => 'Psychologie de l’enfant',
                'description' => 'Matière de démonstration pour l’option Pédagogie maternelle.',
                'options' => ['Pédagogie maternelle'],
            ],
            [
                'code' => 'DID-MAT',
                'nom' => 'Didactique maternelle',
                'description' => 'Matière de démonstration pour l’option Pédagogie maternelle.',
                'options' => ['Pédagogie maternelle'],
            ],
            [
                'code' => 'COM-RDC',
                'nom' => 'Comptabilité',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'ECO-RDC',
                'nom' => 'Économie',
                'description' => 'Matière de démonstration pour les options commerciales et sociales.',
                'options' => ['Commerciale et gestion', 'Sociale'],
            ],
            [
                'code' => 'GES-RDC',
                'nom' => 'Gestion',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'MFI-RDC',
                'nom' => 'Mathématiques financières',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'DCO-RDC',
                'nom' => 'Droit commercial',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'SEC-RDC',
                'nom' => 'Secrétariat',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'BUR-RDC',
                'nom' => 'Bureautique',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'DAC-RDC',
                'nom' => 'Dactylographie',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'STE-RDC',
                'nom' => 'Sténographie',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'CAD-RDC',
                'nom' => 'Correspondance administrative',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'SOC-RDC',
                'nom' => 'Sociologie',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'NUT-RDC',
                'nom' => 'Nutrition',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'EDO-RDC',
                'nom' => 'Économie domestique',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'DEV-RDC',
                'nom' => 'Développement communautaire',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'ART-RDC',
                'nom' => 'Arts plastiques',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'DES-RDC',
                'nom' => 'Dessins',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'MUS-RDC',
                'nom' => 'Musique',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'AGR-RDC',
                'nom' => 'Agriculture',
                'description' => 'Matière commune et technique de démonstration.',
                'options' => ['Agriculture'],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'ENV-RDC',
                'nom' => 'Éducation environnementale',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'CUL-RDC',
                'nom' => 'Culture générale',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'DRT-RDC',
                'nom' => 'Droit',
                'description' => 'Matière de démonstration pour les options commerciales et sociales.',
                'options' => ['Commerciale et gestion', 'Sociale'],
            ],
            [
                'code' => 'STA-RDC',
                'nom' => 'Statistiques',
                'description' => 'Matière de démonstration pour les options commerciales et scientifiques.',
                'options' => ['Commerciale et gestion', 'Sciences'],
            ],
            [
                'code' => 'ENT-RDC',
                'nom' => 'Entrepreneuriat',
                'description' => 'Matière de démonstration pour les options commerciales et techniques.',
                'options' => ['Commerciale et gestion', 'Secrétariat et administration', 'Sociale'],
            ],
            [
                'code' => 'MAR-RDC',
                'nom' => 'Marketing',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'FIS-RDC',
                'nom' => 'Fiscalité',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'BAN-RDC',
                'nom' => 'Banque et assurance',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'LOG-RDC',
                'nom' => 'Logistique',
                'description' => 'Matière de démonstration pour l’option Commerciale et gestion.',
                'options' => ['Commerciale et gestion'],
            ],
            [
                'code' => 'ARC-RDC',
                'nom' => 'Archivage',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'COM-ADM',
                'nom' => 'Communication administrative',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'ORG-RDC',
                'nom' => 'Organisation du travail',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'TTA-RDC',
                'nom' => 'Traitement de texte',
                'description' => 'Matière de démonstration pour l’option Secrétariat et administration.',
                'options' => ['Secrétariat et administration'],
            ],
            [
                'code' => 'TRV-RDC',
                'nom' => 'Travail social',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'ANT-RDC',
                'nom' => 'Anthropologie',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'DEM-RDC',
                'nom' => 'Démographie',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'SAN-RDC',
                'nom' => 'Santé publique',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'PSY-SOC',
                'nom' => 'Psychologie sociale',
                'description' => 'Matière de démonstration pour l’option Sociale.',
                'options' => ['Sociale'],
            ],
            [
                'code' => 'HYG-RDC',
                'nom' => 'Hygiène',
                'description' => 'Matière de démonstration pour les options sociales et pédagogiques.',
                'options' => ['Sociale', 'Pédagogie générale', 'Pédagogie maternelle'],
            ],
            [
                'code' => 'SEC-SAN',
                'nom' => 'Secourisme',
                'description' => 'Matière de démonstration pour les options sociales et sportives.',
                'options' => ['Sociale', 'Éducation physique'],
            ],
            [
                'code' => 'ADM-SCO',
                'nom' => 'Administration scolaire',
                'description' => 'Matière de démonstration pour l’option Pédagogie générale.',
                'options' => ['Pédagogie générale'],
            ],
            [
                'code' => 'SOC-EDU',
                'nom' => 'Sociologie de l’éducation',
                'description' => 'Matière de démonstration pour l’option Pédagogie générale.',
                'options' => ['Pédagogie générale'],
            ],
            [
                'code' => 'MET-RDC',
                'nom' => 'Méthodologie',
                'description' => 'Matière de démonstration pour les options pédagogiques.',
                'options' => ['Pédagogie générale', 'Pédagogie maternelle'],
            ],
            [
                'code' => 'SPE-RDC',
                'nom' => 'Pédagogie spéciale',
                'description' => 'Matière de démonstration pour les options pédagogiques.',
                'options' => ['Pédagogie générale', 'Pédagogie maternelle'],
            ],
            [
                'code' => 'BIO-SPO',
                'nom' => 'Biologie du sport',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
            ],
            [
                'code' => 'KIN-RDC',
                'nom' => 'Kinésithérapie',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
            ],
            [
                'code' => 'SPO-RDC',
                'nom' => 'Sports collectifs',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
            ],
            [
                'code' => 'IND-RDC',
                'nom' => 'Sports individuels',
                'description' => 'Matière de démonstration pour l’option Éducation physique.',
                'options' => ['Éducation physique'],
            ],
            [
                'code' => 'EXP-RDC',
                'nom' => 'Expression orale',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'EXP-ECR',
                'nom' => 'Expression écrite',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'LIT-RDC',
                'nom' => 'Littérature',
                'description' => 'Matière de démonstration pour les options littéraires.',
                'options' => ['Latin-Philosophie', 'Latin-Grec', 'Latin-Mathématique'],
            ],
            [
                'code' => 'ORI-RDC',
                'nom' => 'Orientation scolaire',
                'description' => 'Matière commune de démonstration pour les niveaux scolaires.',
                'options' => [],
                'niveaux' => $nomsNiveaux,
            ],
            [
                'code' => 'ELE-RDC',
                'nom' => 'Électricité',
                'description' => 'Matière technique de démonstration pour l’option Électricité.',
                'options' => ['Électricité'],
            ],
            [
                'code' => 'ELE-IND',
                'nom' => 'Électricité industrielle',
                'description' => 'Matière technique de démonstration pour l’option Électricité.',
                'options' => ['Électricité'],
            ],
            [
                'code' => 'ELC-RDC',
                'nom' => 'Électronique',
                'description' => 'Matière technique de démonstration pour l’option Électronique.',
                'options' => ['Électronique'],
            ],
            [
                'code' => 'TEL-RDC',
                'nom' => 'Télécommunications',
                'description' => 'Matière technique de démonstration pour l’option Électronique.',
                'options' => ['Électronique'],
            ],
            [
                'code' => 'MEC-RDC',
                'nom' => 'Mécanique générale',
                'description' => 'Matière technique de démonstration pour les options mécaniques.',
                'options' => ['Construction mécanique', 'Mécanique automobile'],
            ],
            [
                'code' => 'CON-MEC',
                'nom' => 'Construction mécanique',
                'description' => 'Matière technique de démonstration pour l’option Construction mécanique.',
                'options' => ['Construction mécanique'],
            ],
            [
                'code' => 'MEC-AUT',
                'nom' => 'Mécanique automobile',
                'description' => 'Matière technique de démonstration pour l’option Mécanique automobile.',
                'options' => ['Mécanique automobile'],
            ],
            [
                'code' => 'COU-RDC',
                'nom' => 'Coupe et couture',
                'description' => 'Matière technique de démonstration pour l’option Coupe et couture.',
                'options' => ['Coupe et couture'],
            ],
            [
                'code' => 'MOD-RDC',
                'nom' => 'Modélisme',
                'description' => 'Matière technique de démonstration pour l’option Coupe et couture.',
                'options' => ['Coupe et couture'],
            ],
            [
                'code' => 'ART-MET',
                'nom' => 'Arts et métiers',
                'description' => 'Matière technique de démonstration pour l’option Arts et métiers.',
                'options' => ['Arts et métiers'],
            ],
            [
                'code' => 'ART-CRA',
                'nom' => 'Artisanat',
                'description' => 'Matière technique de démonstration pour l’option Arts et métiers.',
                'options' => ['Arts et métiers'],
            ],
            [
                'code' => 'ELEV-RDC',
                'nom' => 'Élevage',
                'description' => 'Matière technique de démonstration pour l’option Agriculture.',
                'options' => ['Agriculture'],
            ],
            [
                'code' => 'INF-GES',
                'nom' => 'Informatique de gestion',
                'description' => 'Matière technique de démonstration pour l’option Informatique de gestion.',
                'options' => ['Informatique de gestion'],
            ],
            [
                'code' => 'BDD-RDC',
                'nom' => 'Bases de données',
                'description' => 'Matière technique de démonstration pour l’option Informatique de gestion.',
                'options' => ['Informatique de gestion'],
            ],
            [
                'code' => 'PED-TEC',
                'nom' => 'Pédagogie technique',
                'description' => 'Matière de démonstration pour l’option Pédagogique technique.',
                'options' => ['Pédagogique technique'],
            ],
            [
                'code' => 'DID-TEC',
                'nom' => 'Didactique technique',
                'description' => 'Matière de démonstration pour l’option Pédagogique technique.',
                'options' => ['Pédagogique technique'],
            ],
            [
                'code' => 'LAN-VIV',
                'nom' => 'Langues vivantes',
                'description' => 'Matière de démonstration pour l’option Langues vivantes.',
                'options' => ['Langues vivantes'],
            ],
            [
                'code' => 'BIO-CHI',
                'nom' => 'Biologie-Chimie',
                'description' => 'Matière de démonstration pour l’option Bio-Chimie.',
                'options' => ['Bio-Chimie'],
            ],
            [
                'code' => 'MAT-PHY',
                'nom' => 'Mathématiques-Physique',
                'description' => 'Matière de démonstration pour l’option Math-Physique.',
                'options' => ['Math-Physique'],
            ],
        ];

        $nomsOptions = collect($matieres)
            ->flatMap(fn (array $matiere): array => $matiere['options'])
            ->unique()
            ->values();

        $options = Option::query()
            ->whereIn('nom', $nomsOptions)
            ->get()
            ->keyBy('nom');

        $nomsNiveauxUtilises = collect($matieres)
            ->flatMap(fn (array $matiere): array => $matiere['niveaux'] ?? [])
            ->unique()
            ->values();

        $niveaux = Niveau::query()
            ->whereIn('nom', $nomsNiveauxUtilises)
            ->get()
            ->keyBy('nom');

        foreach ($matieres as $donneesMatiere) {
            $identifiantsOptions = [];
            $identifiantsNiveaux = [];

            foreach ($donneesMatiere['options'] as $nomOption) {
                $option = $options->get($nomOption);

                if (! $option instanceof Option) {
                    throw new RuntimeException(
                        "L’option « {$nomOption} » doit être créée avant le seeder des matières."
                    );
                }

                $identifiantsOptions[] = $option->id;
            }

            foreach ($donneesMatiere['niveaux'] ?? [] as $nomNiveau) {
                $niveau = $niveaux->get($nomNiveau);

                if (! $niveau instanceof Niveau) {
                    throw new RuntimeException(
                        "Le niveau « {$nomNiveau} » doit être créé avant le seeder des matières."
                    );
                }

                $identifiantsNiveaux[] = $niveau->id;
            }

            $matiere = Matiere::updateOrCreate(
                ['code' => $donneesMatiere['code']],
                [
                    'nom' => $donneesMatiere['nom'],
                    'description' => $donneesMatiere['description'],
                    'conversion_sur_dix' => false,
                    'statut' => true,
                ]
            );

            $matiere->options()->sync($identifiantsOptions);

            if (array_key_exists('niveaux', $donneesMatiere)) {
                $matiere->niveaux()->sync($identifiantsNiveaux);
            }
        }
    }
}
