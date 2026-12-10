<?php

namespace Tests\Feature;

use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Option;
use Database\Seeders\MatiereSeeder;
use Database\Seeders\NiveauSeeder;
use Database\Seeders\OptionSeeder;
use Database\Seeders\SectionSeeder;

class MatiereSeederTest extends CahierCotesTestCase
{
    public function test_subject_seeder_creates_demo_subjects_and_assigns_them_to_rdc_options(): void
    {
        $this->seed(SectionSeeder::class);
        $this->seed(OptionSeeder::class);
        $this->seed(NiveauSeeder::class);
        $this->seed(MatiereSeeder::class);

        $sciences = Option::query()->where('nom', 'Sciences')->firstOrFail();
        $latinGrec = Option::query()->where('nom', 'Latin-Grec')->firstOrFail();
        $pedagogieMaternelle = Option::query()
            ->where('nom', 'Pédagogie maternelle')
            ->firstOrFail();
        $niveauEb = Niveau::query()->where('nom', '7ème EB')->firstOrFail();
        $niveauSecondaire = Niveau::query()->where('nom', '4ème secondaire')->firstOrFail();
        $francais = Matiere::query()->where('code', 'FRA-RDC')->firstOrFail();

        $this->assertDatabaseHas('matieres', [
            'code' => 'CHI-RDC',
            'nom' => 'Chimie',
        ]);
        $this->assertTrue($sciences->matieres()->where('code', 'CHI-RDC')->exists());
        $this->assertTrue($latinGrec->matieres()->where('code', 'GRE-RDC')->exists());
        $this->assertTrue($pedagogieMaternelle->matieres()->where('code', 'PRE-RDC')->exists());
        $this->assertTrue($niveauEb->matieres()->where('code', 'FRA-RDC')->exists());
        $this->assertTrue($niveauSecondaire->matieres()->where('code', 'FRA-RDC')->exists());
        $this->assertSame(6, $francais->niveaux()->count());
        $this->assertDatabaseHas('matieres', [
            'code' => 'MAT-RDC',
            'conversion_sur_dix' => false,
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'ART-RDC',
            'nom' => 'Arts plastiques',
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'MAR-RDC',
            'nom' => 'Marketing',
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'TRV-RDC',
            'nom' => 'Travail social',
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'ADM-SCO',
            'nom' => 'Administration scolaire',
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'ELE-RDC',
            'nom' => 'Électricité',
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'MEC-AUT',
            'nom' => 'Mécanique automobile',
        ]);
        $this->assertDatabaseHas('matieres', [
            'code' => 'INF-GES',
            'nom' => 'Informatique de gestion',
        ]);
        $this->assertDatabaseHas('options', [
            'nom' => 'Construction mécanique',
        ]);
        $this->assertDatabaseHas('options', [
            'nom' => 'Langues vivantes',
        ]);
        $this->assertSame(96, Matiere::query()->count());
    }
}
