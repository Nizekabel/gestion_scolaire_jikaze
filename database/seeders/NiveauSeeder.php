<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Niveau;

class NiveauSeeder extends Seeder
{
    public function run(): void
    {
        $niveaux = [
            [
                'nom' => '7ème EB',
                'ordre' => 1,
                'description' => 'Septième année de l’éducation de base',
                'statut' => true,
            ],
            [
                'nom' => '8ème EB',
                'ordre' => 2,
                'description' => 'Huitième année de l’éducation de base',
                'statut' => true,
            ],
            [
                'nom' => '1ère secondaire',
                'ordre' => 3,
                'description' => 'Première année du cycle secondaire',
                'statut' => true,
            ],
            [
                'nom' => '2ème secondaire',
                'ordre' => 4,
                'description' => 'Deuxième année du cycle secondaire',
                'statut' => true,
            ],
            [
                'nom' => '3ème secondaire',
                'ordre' => 5,
                'description' => 'Troisième année du cycle secondaire',
                'statut' => true,
            ],
            [
                'nom' => '4ème secondaire',
                'ordre' => 6,
                'description' => 'Quatrième année du cycle secondaire',
                'statut' => true,
            ],
        ];

        foreach ($niveaux as $niveau) {
            Niveau::updateOrCreate(
                ['nom' => $niveau['nom']],
                $niveau
            );
        }
    }
}
