<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'nom' => 'Scientifique',
                'description' => 'Section scientifique',
                'statut' => true,
            ],
            [
                'nom' => 'Littéraire',
                'description' => 'Section littéraire',
                'statut' => true,
            ],
            [
                'nom' => 'Pédagogique',
                'description' => 'Section pédagogique',
                'statut' => true,
            ],
            [
                'nom' => 'Commerciale et technique',
                'description' => 'Section commerciale et technique',
                'statut' => true,
            ],
            [
                'nom' => 'Technique',
                'description' => 'Section technique',
                'statut' => true,
            ],
        ];

        foreach ($sections as $section) {
            Section::updateOrCreate(
                ['nom' => $section['nom']],
                $section
            );
        }
    }
}
