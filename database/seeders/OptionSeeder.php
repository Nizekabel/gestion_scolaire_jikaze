<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Section;
use Illuminate\Database\Seeder;

class OptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            [
                'section' => 'Scientifique',
                'nom' => 'Sciences',
                'description' => 'Mathématique-Physique / Chimie-Biologie',
            ],
            [
                'section' => 'Littéraire',
                'nom' => 'Latin-Philosophie',
                'description' => 'Option littéraire Latin-Philosophie',
            ],
            [
                'section' => 'Littéraire',
                'nom' => 'Latin-Grec',
                'description' => 'Option littéraire Latin-Grec',
            ],
            [
                'section' => 'Littéraire',
                'nom' => 'Latin-Mathématique',
                'description' => 'Option littéraire Latin-Mathématique',
            ],
            [
                'section' => 'Littéraire',
                'nom' => 'Langues vivantes',
                'description' => 'Option littéraire consacrée aux langues vivantes',
            ],
            [
                'section' => 'Scientifique',
                'nom' => 'Bio-Chimie',
                'description' => 'Option scientifique Biologie-Chimie',
            ],
            [
                'section' => 'Scientifique',
                'nom' => 'Math-Physique',
                'description' => 'Option scientifique Mathématiques-Physique',
            ],
            [
                'section' => 'Pédagogique',
                'nom' => 'Pédagogie générale',
                'description' => 'Formation pédagogique générale',
            ],
            [
                'section' => 'Pédagogique',
                'nom' => 'Éducation physique',
                'description' => 'Formation en éducation physique',
            ],
            [
                'section' => 'Pédagogique',
                'nom' => 'Pédagogie maternelle',
                'description' => 'Formation en pédagogie maternelle',
            ],
            [
                'section' => 'Pédagogique',
                'nom' => 'Pédagogique',
                'description' => 'Section pédagogique générale',
            ],
            [
                'section' => 'Commerciale et technique',
                'nom' => 'Commerciale et gestion',
                'description' => 'Formation commerciale et gestion',
            ],
            [
                'section' => 'Commerciale et technique',
                'nom' => 'Secrétariat et administration',
                'description' => 'Formation en secrétariat et administration',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Sociale',
                'description' => 'Formation technique sociale',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Sciences sociales',
                'description' => 'Formation en sciences sociales',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Construction mécanique',
                'description' => 'Fabrication et maintenance mécanique',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Électricité',
                'description' => 'Installations électriques et électroniques',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Électronique',
                'description' => 'Systèmes électroniques et télécommunications',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Mécanique automobile',
                'description' => 'Maintenance et réparation automobile',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Coupe et couture',
                'description' => 'Arts textiles et modélisme',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Arts et métiers',
                'description' => 'Métiers d’art et artisanat',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Agriculture',
                'description' => 'Sciences agronomiques et élevage',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Pédagogique technique',
                'description' => 'Formation pédagogique appliquée au technique',
            ],
            [
                'section' => 'Technique',
                'nom' => 'Informatique de gestion',
                'description' => 'Informatique appliquée et gestion de données',
            ],
        ];

        foreach ($options as $item) {
            $section = Section::where('nom', $item['section'])->firstOrFail();

            Option::updateOrCreate(
                [
                    'section_id' => $section->id,
                    'nom' => $item['nom'],
                ],
                [
                    'description' => $item['description'],
                    'statut' => true,
                ]
            );
        }
    }
}
