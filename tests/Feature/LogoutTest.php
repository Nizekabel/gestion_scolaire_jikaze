<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Niveau;
use App\Models\User;
use App\UserRole;

class LogoutTest extends CahierCotesTestCase
{
    public function test_staff_roles_can_log_out_and_cannot_reopen_private_pages(): void
    {
        $cases = [
            [UserRole::Administrator, route('dashboard')],
            [UserRole::Prefect, route('prefect.dashboard')],
            [UserRole::Secretary, route('secretary.dashboard')],
            [UserRole::Accountant, route('finance.dashboard')],
            [UserRole::Teacher, route('teacher.dashboard')],
        ];

        foreach ($cases as [$role, $dashboard]) {
            $user = User::factory()->create([
                'role' => $role,
                'is_active' => true,
            ]);

            $this->actingAs($user)
                ->get($dashboard)
                ->assertOk();

            $this->post(route('deconnexion'))
                ->assertRedirect(route('accueil'));

            $this->assertGuest();
            $this->get($dashboard)
                ->assertRedirect(route('connexion'));
        }
    }

    public function test_student_can_log_out_and_cannot_reopen_the_student_space(): void
    {
        $level = Niveau::create([
            'nom' => 'Niveau déconnexion',
            'ordre' => Niveau::query()->count() + 1,
            'statut' => true,
        ]);
        $class = Classe::create([
            'niveau_id' => $level->id,
            'nom' => 'Classe déconnexion',
            'statut' => true,
        ]);
        $studentProfile = Eleve::create([
            'nom' => 'Élève',
            'prenom' => 'Déconnexion',
            'sexe' => 'F',
            'classe_id' => $class->id,
            'statut' => true,
        ]);
        $student = User::factory()->create([
            'role' => UserRole::Student,
            'is_active' => true,
            'eleve_id' => $studentProfile->id,
            'must_change_password' => false,
        ]);

        $student = $student->fresh();

        $this->assertSame(UserRole::Student, $student->role);
        $this->assertSame(
            ['web'],
            app('router')->getRoutes()->getByName('deconnexion')->gatherMiddleware()
        );

        $this->actingAs($student)
            ->post(route('deconnexion'))
            ->assertRedirect(route('eleve.login'));

        $this->assertGuest();
        $this->get(route('eleve.dashboard'))
            ->assertRedirect(route('connexion'));
        $this->get(route('eleve.notes'))
            ->assertRedirect(route('connexion'));
    }

    public function test_logout_requires_post_and_csrf_protection(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->actingAs($user)
            ->get(route('deconnexion'))
            ->assertMethodNotAllowed();

        $this->assertAuthenticatedAs($user);
    }
}
