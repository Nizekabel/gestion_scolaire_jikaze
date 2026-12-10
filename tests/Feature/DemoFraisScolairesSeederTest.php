<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Niveau;
use App\Models\TypeFraisScolaire;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoFraisScolairesSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class DemoFraisScolairesSeederTest extends CahierCotesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $exitCode = Artisan::call('migrate', [
            '--path' => [base_path('database/migrations/2026_12_09_063253_create_type_frais_scolaires_table.php')],
            '--realpath' => true,
            '--force' => true,
        ]);

        if ($exitCode !== 0) {
            throw new \RuntimeException(Artisan::output());
        }

        Schema::create('tarif_frais_scolaires', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('type_frais_scolaire_id')
                ->constrained('type_frais_scolaires')
                ->restrictOnDelete();
            $table->foreignId('niveau_id')
                ->constrained('niveaux')
                ->restrictOnDelete();
            $table->foreignId('annee_scolaire_id')
                ->constrained('annee_scolaires')
                ->restrictOnDelete();
            $table->decimal('montant', 12, 2);
            $table->string('devise', 3)->default('CDF');
            $table->string('periodicite')->default('annuelle');
            $table->text('reference_officielle')->nullable();
            $table->date('date_reference')->nullable();
            $table->boolean('statut')->default(true);
            $table->timestamps();
            $table->unique(
                ['type_frais_scolaire_id', 'niveau_id', 'annee_scolaire_id'],
                'tarif_frais_niveau_annee_unique'
            );
        });
    }

    public function test_database_seeder_creates_demo_fee_types_and_level_tariffs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('type_frais_scolaires', 16);
        $this->assertDatabaseCount('tarif_frais_scolaires', 87);

        $annee = AnneeScolaire::query()->where('statut', true)->firstOrFail();
        $minerval = TypeFraisScolaire::query()->where('nom', 'Minerval')->firstOrFail();
        $examenEtat = TypeFraisScolaire::query()
            ->where('nom', 'Participation à l’Examen d’État')
            ->firstOrFail();
        $niveauTerminal = Niveau::query()->where('nom', '4ème secondaire')->firstOrFail();

        $this->assertSame(6, $minerval->tarifs()->where('annee_scolaire_id', $annee->id)->count());
        $this->assertSame(1, $examenEtat->tarifs()->where('annee_scolaire_id', $annee->id)->count());
        $this->assertDatabaseHas('tarif_frais_scolaires', [
            'type_frais_scolaire_id' => $examenEtat->id,
            'niveau_id' => $niveauTerminal->id,
            'annee_scolaire_id' => $annee->id,
            'montant' => 30000,
            'devise' => 'CDF',
            'periodicite' => 'unique',
            'reference_officielle' => 'Données de démonstration — montant indicatif non officiel, à valider par l’établissement.',
        ]);
    }

    public function test_fee_seeder_preserves_existing_tariff_values_when_repeated(): void
    {
        $this->seed(DatabaseSeeder::class);

        $type = TypeFraisScolaire::query()->where('nom', 'Minerval')->firstOrFail();
        $tarif = $type->tarifs()->firstOrFail();
        $tarif->update(['montant' => 123456]);

        $this->seed(DemoFraisScolairesSeeder::class);

        $this->assertDatabaseCount('type_frais_scolaires', 16);
        $this->assertDatabaseCount('tarif_frais_scolaires', 87);
        $this->assertSame('123456.00', $tarif->fresh()->montant);
    }
}
