<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Niveau;
use Database\Seeders\DemoElevesNordKivuSeeder;

class DemoElevesNordKivuSeederTest extends CahierCotesTestCase
{
    public function test_demo_students_are_added_once_without_changing_existing_records(): void
    {
        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);
        $niveau = Niveau::create([
            'nom' => '7ème EB',
            'ordre' => 1,
            'statut' => true,
        ]);
        $classe = Classe::create([
            'niveau_id' => $niveau->id,
            'nom' => '7ème EB A',
            'statut' => true,
        ]);
        $eleveExistant = new Eleve([
            'nom' => 'Eleve',
            'prenom' => 'Existant',
            'sexe' => 'M',
            'classe_id' => $classe->id,
            'statut' => true,
        ]);
        $eleveExistant->matricule = 'BASELINE-EXISTANT';
        $eleveExistant->save();
        $inscriptionExistante = Inscription::create([
            'eleve_id' => $eleveExistant->id,
            'classe_id' => $classe->id,
            'annee_scolaire_id' => $annee->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);

        $seeder = app(DemoElevesNordKivuSeeder::class);
        $seeder->run();
        $seeder->run();

        $this->assertSame(9, Eleve::query()->count());
        $this->assertSame(9, Inscription::query()->count());
        $this->assertSame(
            8,
            Eleve::query()->where('matricule', 'like', 'DEMO-NK-%')->count()
        );
        $this->assertSame(
            9,
            Inscription::query()
                ->where('classe_id', $classe->id)
                ->where('annee_scolaire_id', $annee->id)
                ->where('statut', 'active')
                ->count()
        );
        $this->assertDatabaseHas('eleves', [
            'id' => $eleveExistant->id,
            'matricule' => 'BASELINE-EXISTANT',
            'nom' => 'Eleve',
            'prenom' => 'Existant',
            'classe_id' => $classe->id,
        ]);
        $this->assertDatabaseHas('inscriptions', [
            'id' => $inscriptionExistante->id,
            'eleve_id' => $eleveExistant->id,
            'classe_id' => $classe->id,
            'annee_scolaire_id' => $annee->id,
            'statut' => 'active',
        ]);
        $this->assertSame(
            '2026-09-01',
            $inscriptionExistante->fresh()->date_inscription->toDateString()
        );
    }
}
