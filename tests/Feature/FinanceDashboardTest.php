<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Niveau;
use App\Models\PaiementFraisScolaire;
use App\Models\TarifFraisScolaire;
use App\Models\TypeFraisScolaire;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FinanceDashboardTest extends CahierCotesTestCase
{
    public function test_accountant_dashboard_displays_financial_summary(): void
    {
        $this->createFinanceTables();
        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);
        [$year, $class, $inscription, $tarif] = $this->createFinancialData();

        PaiementFraisScolaire::create([
            'inscription_id' => $inscription->id,
            'tarif_frais_scolaire_id' => $tarif->id,
            'numero_recu' => 'JIK-TEST-000001',
            'date_paiement' => today(),
            'montant_paye' => 100,
            'devise' => 'CDF',
            'mode_paiement' => 'especes',
        ]);

        $this->actingAs($accountant)
            ->get(route('finance.dashboard'))
            ->assertOk()
            ->assertSee('Recettes du jour')
            ->assertSee('Recettes de la semaine')
            ->assertSee('Recettes du mois')
            ->assertSee('Recettes de l’année scolaire')
            ->assertSee('Élèves ayant payé')
            ->assertSee('Élèves avec frais impayés')
            ->assertSee('Situation des paiements par classe')
            ->assertSee('Dernières opérations financières')
            ->assertSee('100,00 CDF');
    }

    public function test_accountant_can_filter_payments_by_financial_criteria(): void
    {
        $this->createFinanceTables();
        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);
        [$year, $class, $inscription, $tarif] = $this->createFinancialData();
        $payment = PaiementFraisScolaire::create([
            'inscription_id' => $inscription->id,
            'tarif_frais_scolaire_id' => $tarif->id,
            'numero_recu' => 'JIK-FILTER-000001',
            'date_paiement' => today(),
            'montant_paye' => 100,
            'devise' => 'CDF',
            'mode_paiement' => 'especes',
        ]);

        $this->actingAs($accountant)
            ->get(route('paiements_frais_scolaires.index', [
                'annee_scolaire_id' => $year->id,
                'classe_id' => $class->id,
                'eleve_id' => $inscription->eleve_id,
                'type_frais_scolaire_id' => $tarif->type_frais_scolaire_id,
                'periodicite' => 'annuelle',
                'date_debut' => today()->toDateString(),
                'date_fin' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee($payment->numero_recu)
            ->assertSee('Recherche et filtres financiers');
    }

    public function test_accountant_cannot_access_pedagogical_modules(): void
    {
        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);

        foreach ([
            route('eleves.index'),
            route('notes.index'),
            route('cahiers_cotes.index'),
            route('bulletins.index'),
            route('evaluations.index'),
        ] as $url) {
            $this->actingAs($accountant)
                ->get($url)
                ->assertForbidden();
        }
    }

    /**
     * @return array{0: AnneeScolaire, 1: Classe, 2: Inscription, 3: TarifFraisScolaire}
     */
    private function createFinancialData(): array
    {
        $year = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);
        $level = Niveau::create([
            'nom' => '1ère secondaire',
            'ordre' => 1,
            'statut' => true,
        ]);
        $class = Classe::create([
            'niveau_id' => $level->id,
            'nom' => '1ère A',
            'statut' => true,
        ]);
        $student = Eleve::create([
            'nom' => 'Kavira',
            'prenom' => 'Alice',
            'sexe' => 'F',
            'classe_id' => $class->id,
            'statut' => true,
        ]);
        $inscription = Inscription::create([
            'eleve_id' => $student->id,
            'classe_id' => $class->id,
            'annee_scolaire_id' => $year->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);
        $type = TypeFraisScolaire::create([
            'nom' => 'Minerval',
            'statut' => true,
        ]);
        $tarif = TarifFraisScolaire::create([
            'type_frais_scolaire_id' => $type->id,
            'niveau_id' => $level->id,
            'annee_scolaire_id' => $year->id,
            'montant' => 100,
            'devise' => 'CDF',
            'periodicite' => 'annuelle',
            'statut' => true,
        ]);

        return [$year, $class, $inscription, $tarif];
    }

    private function createFinanceTables(): void
    {
        Schema::create('type_frais_scolaires', function (Blueprint $table): void {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->boolean('statut')->default(true);
            $table->timestamps();
        });

        Schema::create('tarif_frais_scolaires', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('type_frais_scolaire_id');
            $table->foreignId('niveau_id');
            $table->foreignId('annee_scolaire_id');
            $table->decimal('montant', 12, 2);
            $table->string('devise', 3)->default('CDF');
            $table->string('periodicite')->default('annuelle');
            $table->text('reference_officielle')->nullable();
            $table->date('date_reference')->nullable();
            $table->boolean('statut')->default(true);
            $table->timestamps();
        });

        Schema::create('paiement_frais_scolaires', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inscription_id');
            $table->foreignId('tarif_frais_scolaire_id');
            $table->string('numero_recu');
            $table->date('date_paiement');
            $table->decimal('montant_paye', 12, 2);
            $table->string('devise', 3)->default('CDF');
            $table->string('mode_paiement');
            $table->string('reference_transaction')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();
        });
    }
}
