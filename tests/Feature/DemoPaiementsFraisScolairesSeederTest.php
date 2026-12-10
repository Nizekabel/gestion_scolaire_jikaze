<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Niveau;
use App\Models\PaiementFraisScolaire;
use App\Models\TarifFraisScolaire;
use Database\Seeders\DemoElevesNordKivuSeeder;
use Database\Seeders\DemoFraisScolairesSeeder;
use Database\Seeders\DemoPaiementsFraisScolairesSeeder;
use Database\Seeders\NiveauSeeder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DemoPaiementsFraisScolairesSeederTest extends CahierCotesTestCase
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
            throw new RuntimeException(Artisan::output());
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

        $exitCode = Artisan::call('migrate', [
            '--path' => [base_path('database/migrations/2026_12_09_072020_create_paiement_frais_scolaires_table.php')],
            '--realpath' => true,
            '--force' => true,
        ]);

        if ($exitCode !== 0) {
            throw new RuntimeException(Artisan::output());
        }
    }

    public function test_seeder_creates_marked_payments_for_demo_students_and_matching_fees(): void
    {
        $this->seedDemoPrerequisites();

        $this->seed(DemoPaiementsFraisScolairesSeeder::class);

        $this->assertDatabaseCount('paiement_frais_scolaires', 8);
        $eleve = Eleve::query()->where('matricule', 'DEMO-NK-2026-0001')->firstOrFail();
        $inscription = $eleve->inscriptions()->firstOrFail();
        $paiement = PaiementFraisScolaire::query()
            ->where('numero_recu', 'DEMO-2026-2027-PAI-001')
            ->firstOrFail();
        $tarif = $paiement->tarifFraisScolaire;

        $this->assertDatabaseHas('paiement_frais_scolaires', [
            'id' => $paiement->id,
            'inscription_id' => $inscription->id,
            'tarif_frais_scolaire_id' => $tarif->id,
            'montant_paye' => 10000,
            'devise' => 'CDF',
            'mode_paiement' => 'especes',
            'reference_transaction' => 'DEMO-TXN-2026-2027-001',
            'observation' => 'PAIEMENT FICTIF DE DÉMONSTRATION — ne constitue pas un encaissement réel.',
        ]);
        $this->assertSame('Minerval', $tarif->typeFraisScolaire->nom);
        $this->assertSame($inscription->classe->niveau_id, $tarif->niveau_id);
        $this->assertSame($inscription->annee_scolaire_id, $tarif->annee_scolaire_id);
        $this->assertSame(8, PaiementFraisScolaire::query()
            ->where('numero_recu', 'like', 'DEMO-%')
            ->where('observation', 'PAIEMENT FICTIF DE DÉMONSTRATION — ne constitue pas un encaissement réel.')
            ->count());
    }

    public function test_seeding_again_does_not_duplicate_or_overwrite_demo_payments(): void
    {
        $this->seedDemoPrerequisites();
        $this->seed(DemoPaiementsFraisScolairesSeeder::class);

        $paiement = PaiementFraisScolaire::query()
            ->where('numero_recu', 'DEMO-2026-2027-PAI-001')
            ->firstOrFail();
        $paiement->update(['montant_paye' => 12345]);

        $this->seed(DemoPaiementsFraisScolairesSeeder::class);

        $this->assertDatabaseCount('paiement_frais_scolaires', 8);
        $this->assertSame('12345.00', $paiement->fresh()->montant_paye);
    }

    public function test_overpayment_conflict_rolls_back_new_demo_receipts(): void
    {
        $this->seedDemoPrerequisites();

        $eleve = Eleve::query()->where('matricule', 'DEMO-NK-2026-0002')->firstOrFail();
        $inscription = $eleve->inscriptions()->firstOrFail();
        $tarif = TarifFraisScolaire::query()
            ->where('niveau_id', $inscription->classe->niveau_id)
            ->where('annee_scolaire_id', $inscription->annee_scolaire_id)
            ->whereHas(
                'typeFraisScolaire',
                fn (Builder $query): Builder => $query->where('nom', 'Frais d’inscription')
            )
            ->firstOrFail();
        PaiementFraisScolaire::query()->create([
            'inscription_id' => $inscription->id,
            'tarif_frais_scolaire_id' => $tarif->id,
            'numero_recu' => 'JIK-BASELINE-DEMO-CONFLICT',
            'date_paiement' => '2026-12-01',
            'montant_paye' => 10000,
            'devise' => 'CDF',
            'mode_paiement' => 'especes',
        ]);

        try {
            $this->seed(DemoPaiementsFraisScolairesSeeder::class);
            $this->fail('Le seeder aurait dû refuser un tarif déjà soldé.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('dépasserait le tarif', $exception->getMessage());
        }

        $this->assertDatabaseCount('paiement_frais_scolaires', 1);
        $this->assertDatabaseMissing('paiement_frais_scolaires', [
            'numero_recu' => 'DEMO-2026-2027-PAI-001',
        ]);
        $this->assertDatabaseHas('paiement_frais_scolaires', [
            'numero_recu' => 'JIK-BASELINE-DEMO-CONFLICT',
            'montant_paye' => 10000,
        ]);
    }

    private function seedDemoPrerequisites(): void
    {
        AnneeScolaire::query()->create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);
        $this->seed(NiveauSeeder::class);

        $niveau = Niveau::query()->where('nom', '7ème EB')->firstOrFail();
        Classe::query()->create([
            'niveau_id' => $niveau->id,
            'nom' => '7ème EB A',
            'statut' => true,
        ]);

        $this->seed(DemoElevesNordKivuSeeder::class);
        $this->seed(DemoFraisScolairesSeeder::class);
    }
}
