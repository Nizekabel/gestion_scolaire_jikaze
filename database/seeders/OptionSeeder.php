<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\Option;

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
