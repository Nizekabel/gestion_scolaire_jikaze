<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Niveau;
use App\Models\User;
use App\UserRole;
use Illuminate\Support\Facades\Hash;

class UserManagementTest extends CahierCotesTestCase
{
    public function test_administrator_can_filter_users_by_role_and_identity(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $teacher = User::factory()->create([
            'name' => 'Alice Kabanga',
            'username' => 'alice.teacher',
            'email' => 'alice.teacher@example.test',
            'role' => UserRole::Teacher,
        ]);
        $student = $this->createStudentUser('JIK-FILTER-0001');

        $this->actingAs($administrator)
            ->get(route('users.index', [
                'role' => UserRole::Teacher->value,
                'identite' => 'alice',
            ]))
            ->assertOk()
            ->assertSee('Alice Kabanga')
            ->assertDontSee($student->name);

        $this->actingAs($administrator)
            ->get(route('users.index', [
                'identite' => 'JIK-FILTER-0001',
            ]))
            ->assertOk()
            ->assertDontSee($student->name);

        $this->actingAs($administrator)
            ->get(route('users.index', [
                'identifiant' => 'JIK-FILTER-0001',
            ]))
            ->assertOk()
            ->assertSee($student->name)
            ->assertDontSee($teacher->name);

        $this->actingAs($administrator)
            ->get(route('users.index', [
                'identifiant' => 'alice.teacher',
            ]))
            ->assertOk()
            ->assertSee($teacher->name)
            ->assertDontSee($student->name);
    }

    public function test_administrator_can_create_a_user_account(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->actingAs($administrator)
            ->post(route('users.store'), [
                'name' => 'Alice Kabanga',
                'username' => 'alice.kabanga',
                'email' => 'alice@example.test',
                'password' => 'secure-password',
                'password_confirmation' => 'secure-password',
                'role' => UserRole::Secretary->value,
                'is_active' => 1,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'username' => 'alice.kabanga',
            'email' => 'alice@example.test',
            'role' => UserRole::Secretary->value,
            'is_active' => true,
        ]);
    }

    public function test_non_administrator_cannot_access_user_management(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);

        $this->actingAs($teacher)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_inactive_user_cannot_sign_in(): void
    {
        $user = User::factory()->create([
            'username' => 'inactive-user',
            'password' => 'secure-password',
            'role' => UserRole::Secretary,
            'is_active' => false,
        ]);

        $this->from(route('connexion'))
            ->post(route('connexion.store'), [
                'login' => 'inactive-user',
                'password' => 'secure-password',
            ])
            ->assertRedirect(route('connexion'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->assertNull($user->fresh()->last_login_at);
    }

    public function test_successful_login_records_the_last_login_timestamp(): void
    {
        $user = User::factory()->create([
            'username' => 'active-user',
            'password' => 'secure-password',
            'role' => UserRole::Accountant,
            'is_active' => true,
        ]);

        $this->post(route('connexion.store'), [
            'login' => 'active-user',
            'password' => 'secure-password',
        ])
            ->assertRedirect(route('finance.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_administrator_can_change_role_and_reset_password(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $user = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);

        $this->actingAs($administrator)
            ->put(route('users.update', $user), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => UserRole::Prefect->value,
                'is_active' => 1,
            ])
            ->assertRedirect(route('users.index'));

        $this->actingAs($administrator)
            ->put(route('users.password.reset', $user), [
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('users.index'));

        $user->refresh();

        $this->assertSame(UserRole::Prefect, $user->role);
        $this->assertTrue(Hash::check('new-secure-password', $user->password));
    }

    public function test_administrator_cannot_deactivate_their_own_account(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->actingAs($administrator)
            ->patch(route('users.status.update', $administrator), [
                'is_active' => 0,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('is_active');

        $this->assertTrue($administrator->fresh()->is_active);
    }

    private function createStudentUser(string $matricule): User
    {
        $level = Niveau::create([
            'nom' => "Niveau {$matricule}",
            'ordre' => Niveau::query()->count() + 1,
            'statut' => true,
        ]);
        $class = Classe::create([
            'niveau_id' => $level->id,
            'nom' => "Classe {$matricule}",
            'statut' => true,
        ]);
        $student = Eleve::create([
            'nom' => 'Mumba',
            'postnom' => 'Kavira',
            'prenom' => 'Grace',
            'sexe' => 'F',
            'classe_id' => $class->id,
            'statut' => true,
        ]);
        $student->matricule = $matricule;
        $student->save();

        return User::factory()->create([
            'name' => 'Mumba Kavira Grace',
            'username' => null,
            'email' => 'student.filter@example.test',
            'role' => UserRole::Student,
            'eleve_id' => $student->id,
            'must_change_password' => true,
        ]);
    }
}
