<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Niveau;
use App\Models\User;
use App\UserRole;

class SecretaryDashboardTest extends CahierCotesTestCase
{
    public function test_secretary_dashboard_displays_administrative_summary(): void
    {
        $secretary = User::factory()->create([
            'role' => UserRole::Secretary,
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
        $student = Eleve::create([
            'nom' => 'Kavira',
            'prenom' => 'Alice',
            'sexe' => 'F',
            'classe_id' => $class->id,
            'statut' => true,
        ]);
        Inscription::create([
            'eleve_id' => $student->id,
            'classe_id' => $class->id,
            'annee_scolaire_id' => $year->id,
            'date_inscription' => now()->subDays(2),
            'statut' => 'active',
        ]);

        $this->actingAs($secretary)
            ->get(route('secretary.dashboard'))
            ->assertOk()
            ->assertSee('Gestion administrative et scolaire')
            ->assertSee('Élèves enregistrés')
            ->assertSee('Nouvelles inscriptions')
            ->assertSee('Réinscriptions')
            ->assertSee('Effectifs par classe')
            ->assertSee('Inscriptions récentes')
            ->assertSee($student->nom);
    }

    public function test_secretary_cannot_access_administrator_finance_or_other_role_spaces(): void
    {
        $secretary = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);

        foreach ([
            route('dashboard'),
            route('users.index'),
            route('activity_logs.index'),
            route('backups.index'),
            route('settings.edit'),
            route('finance.dashboard'),
            route('teacher.dashboard'),
            route('paiements_frais_scolaires.index'),
        ] as $url) {
            $this->actingAs($secretary)
                ->get($url)
                ->assertForbidden();
        }

        $this->actingAs($secretary)
            ->get(route('secretary.dashboard'))
            ->assertOk();
    }

    public function test_secretary_login_redirects_to_secretary_dashboard(): void
    {
        $secretary = User::factory()->create([
            'username' => 'secretary-test',
            'password' => 'secure-password',
            'role' => UserRole::Secretary,
            'is_active' => true,
        ]);

        $this->post(route('connexion.store'), [
            'login' => $secretary->username,
            'password' => 'secure-password',
        ])
            ->assertRedirect(route('secretary.dashboard'));
    }
}
