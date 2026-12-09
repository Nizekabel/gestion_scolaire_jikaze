<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Niveau;
use App\Models\Option;
use App\Models\Classe;

class ClasseSeeder extends Seeder
{
    public function run(): void
    {
        // Les lettres des classes parallèles
        $paralleles = ['A', 'B', 'C', 'D'];

        // Les niveaux sans option : 7ème et 8ème EB
        $niveauxSansOption = ['7ème EB', '8ème EB'];

        foreach ($niveauxSansOption as $nomNiveau) {
            $niveau = Niveau::where('nom', $nomNiveau)->firstOrFail();

            foreach ($paralleles as $lettre) {
                Classe::updateOrCreate(
                    [
                        'niveau_id' => $niveau->id,
                        'option_id' => null,
                        'nom' => $nomNiveau . ' ' . $lettre,
                    ],
                    [
                        'description' => 'Classe parallèle ' . $lettre,
                        'statut' => true,
                    ]
                );
            }
        }

        // Les niveaux organisés par option
        $niveauxAvecOptions = [
            '1ère secondaire',
            '2ème secondaire',
            '3ème secondaire',
            '4ème secondaire',
        ];

        foreach ($niveauxAvecOptions as $nomNiveau) {
            $niveau = Niveau::where('nom', $nomNiveau)->firstOrFail();

            $options = Option::where('statut', true)->get();

            foreach ($options as $option) {
                foreach ($paralleles as $lettre) {
                    Classe::updateOrCreate(
                        [
                            'niveau_id' => $niveau->id,
                            'option_id' => $option->id,
                            'nom' => $nomNiveau . ' ' . $option->nom . ' ' . $lettre,
                        ],
                        [
                            'description' => 'Classe de ' . $option->nom
                                . ', parallèle ' . $lettre,
                            'statut' => true,
                        ]
                    );
                }
            }
        }
    }
}
