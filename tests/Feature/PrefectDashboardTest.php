<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Note;
use App\Models\PeriodeScolaire;
use App\Models\User;
use App\UserRole;

class PrefectDashboardTest extends CahierCotesTestCase
{
    public function test_prefect_dashboard_displays_pedagogical_summary(): void
    {
        $prefect = User::factory()->create([
            'role' => UserRole::Prefect,
        ]);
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
        $subject = Matiere::create([
            'code' => 'MAT-PREFET',
            'nom' => 'Mathématiques',
            'conversion_sur_dix' => false,
            'statut' => true,
        ]);
        $level->matieres()->attach($subject);
        $period = PeriodeScolaire::create([
            'annee_scolaire_id' => $year->id,
            'numero' => 1,
            'semestre' => 1,
            'nom' => 'Période 1',
            'date_debut' => '2026-09-01',
            'date_fin' => '2026-10-15',
            'statut' => true,
        ]);
        $evaluation = Evaluation::create([
            'periode_scolaire_id' => $period->id,
            'classe_id' => $class->id,
            'matiere_id' => $subject->id,
            'titre' => 'Devoir 1',
            'type' => 'Devoir',
            'date_evaluation' => '2026-09-15',
            'bareme' => 20,
            'coefficient' => 1,
            'statut' => true,
        ]);

        $inscriptions = collect();

        foreach (['Alice', 'Grace'] as $name) {
            $student = Eleve::create([
                'nom' => $name,
                'prenom' => 'Test',
                'sexe' => 'F',
                'classe_id' => $class->id,
                'statut' => true,
            ]);
            $inscriptions->push(Inscription::create([
                'eleve_id' => $student->id,
                'classe_id' => $class->id,
                'annee_scolaire_id' => $year->id,
                'date_inscription' => '2026-09-01',
                'statut' => 'active',
            ]));
        }

        Note::create([
            'evaluation_id' => $evaluation->id,
            'inscription_id' => $inscriptions->first()->id,
            'note' => 15,
        ]);

        $this->actingAs($prefect)
            ->get(route('prefect.dashboard'))
            ->assertOk()
            ->assertSee('Supervision pédagogique')
            ->assertSee('Progression des notes')
            ->assertSee('Évaluations en attente')
            ->assertSee('Résultats définitifs')
            ->assertSee('Résultats provisoires')
            ->assertSee('50,0 %');
    }

    public function test_prefect_cannot_access_administration_or_financial_management(): void
    {
        $prefect = User::factory()->create([
            'role' => UserRole::Prefect,
        ]);

        foreach ([
            route('dashboard'),
            route('users.index'),
            route('activity_logs.index'),
            route('backups.index'),
            route('settings.edit'),
            route('paiements_frais_scolaires.create'),
        ] as $url) {
            $this->actingAs($prefect)
                ->get($url)
                ->assertForbidden();
        }

        $this->actingAs($prefect)
            ->get(route('prefect.dashboard'))
            ->assertOk();
    }

    public function test_prefect_login_redirects_to_prefect_dashboard(): void
    {
        $prefect = User::factory()->create([
            'username' => 'prefect-test',
            'password' => 'secure-password',
            'role' => UserRole::Prefect,
            'is_active' => true,
        ]);

        $this->post(route('connexion.store'), [
            'login' => $prefect->username,
            'password' => 'secure-password',
        ])
            ->assertRedirect(route('prefect.dashboard'));
    }
}
