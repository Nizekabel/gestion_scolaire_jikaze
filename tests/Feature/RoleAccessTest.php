<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;

class RoleAccessTest extends CahierCotesTestCase
{
    public function test_demo_role_accounts_reach_their_expected_spaces(): void
    {
        $cases = [
            ['prefet.demo', UserRole::Prefect, route('prefect.dashboard')],
            ['secretaire.demo', UserRole::Secretary, route('secretary.dashboard')],
            ['comptable.demo', UserRole::Accountant, route('finance.dashboard')],
            ['enseignant.demo', UserRole::Teacher, route('teacher.dashboard')],
        ];

        foreach ($cases as [$username, $role, $dashboard]) {
            $user = User::factory()->create([
                'username' => $username,
                'password' => '1234',
                'role' => $role,
                'is_active' => true,
            ]);

            $this->post(route('connexion.store'), [
                'login' => $username,
                'password' => '1234',
            ])
                ->assertRedirect($dashboard);

            $this->get($dashboard)->assertOk();
            auth()->logout();
        }
    }

    public function test_each_role_is_redirected_to_its_own_dashboard_after_login(): void
    {
        $cases = [
            [UserRole::Administrator, route('dashboard')],
            [UserRole::Prefect, route('prefect.dashboard')],
            [UserRole::Secretary, route('secretary.dashboard')],
            [UserRole::Accountant, route('finance.dashboard')],
            [UserRole::Teacher, route('teacher.dashboard')],
        ];

        foreach ($cases as [$role, $expectedDashboard]) {
            $user = User::factory()->create([
                'username' => "role-{$role->value}",
                'password' => 'secure-password',
                'role' => $role,
                'is_active' => true,
            ]);

            $this->post(route('connexion.store'), [
                'login' => $user->username,
                'password' => 'secure-password',
            ])
                ->assertRedirect($expectedDashboard);

            auth()->logout();
        }
    }

    public function test_student_cannot_login_from_administration_and_cannot_access_any_administration_route(): void
    {
        $student = User::factory()->create([
            'username' => 'JIK-SECURITY-0001',
            'password' => '1234',
            'role' => UserRole::Student,
            'is_active' => true,
        ]);

        $this->from(route('connexion'))
            ->post(route('connexion.store'), [
                'login' => $student->username,
                'password' => '1234',
            ])
            ->assertRedirect(route('connexion'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();

        foreach ([
            route('dashboard'),
            route('users.index'),
            route('activity_logs.index'),
            route('backups.index'),
            route('eleves.index'),
            route('notes.index'),
            route('cahiers_cotes.index'),
            route('bulletins.index'),
            route('paiements_frais_scolaires.index'),
            route('finance.dashboard'),
            route('teacher.dashboard'),
        ] as $url) {
            $this->actingAs($student)
                ->get($url)
                ->assertForbidden();
        }
    }

    /**
     * @return array<string, array{UserRole, string, bool, bool}>
     */
    public static function forbiddenPageDestinations(): array
    {
        return [
            'prefect space' => [UserRole::Prefect, 'prefect.dashboard', false, true],
            'secretary space' => [UserRole::Secretary, 'secretary.dashboard', false, true],
            'accounting space' => [UserRole::Accountant, 'finance.dashboard', false, true],
            'teacher space' => [UserRole::Teacher, 'teacher.dashboard', false, true],
            'student space' => [UserRole::Student, 'eleve.dashboard', false, true],
            'student password update' => [UserRole::Student, 'eleve.password.edit', true, true],
            'inactive account' => [UserRole::Accountant, 'accueil', false, false],
        ];
    }

    #[DataProvider('forbiddenPageDestinations')]
    public function test_forbidden_page_offers_a_safe_role_appropriate_redirect(
        UserRole $role,
        string $destinationRoute,
        bool $mustChangePassword,
        bool $isActive
    ): void {
        $user = User::factory()->create([
            'role' => $role,
            'must_change_password' => $mustChangePassword,
            'is_active' => $isActive,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden()
            ->assertSee('Accès refusé')
            ->assertSee('403')
            ->assertSee(route($destinationRoute))
            ->assertSee('Changer de compte')
            ->assertSee(route('deconnexion'));
    }

    public function test_school_roles_can_access_school_modules(): void
    {
        foreach ([UserRole::Administrator, UserRole::Prefect, UserRole::Secretary] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('eleves.index'))
                ->assertOk();
        }
    }

    public function test_non_school_roles_cannot_access_school_modules(): void
    {
        foreach ([UserRole::Accountant, UserRole::Student] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('eleves.index'))
                ->assertForbidden();
        }
    }

    public function test_teacher_cannot_access_administration_or_school_management(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);

        foreach ([
            route('dashboard'),
            route('users.index'),
            route('activity_logs.index'),
            route('backups.index'),
            route('annees_scolaires.index'),
            route('inscriptions.create'),
            route('matieres.create'),
            route('classes.create'),
            route('paiements_frais_scolaires.index'),
        ] as $url) {
            $this->actingAs($teacher)
                ->get($url)
                ->assertForbidden();
        }

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk();

        $this->actingAs($teacher)
            ->get(route('evaluations.create'))
            ->assertOk();
    }

    public function test_accountant_only_has_finance_space(): void
    {
        $this->createFinanceTables();

        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);

        $this->actingAs($accountant)
            ->get(route('finance.dashboard'))
            ->assertOk();

        foreach ([
            route('dashboard'),
            route('users.index'),
            route('activity_logs.index'),
            route('backups.index'),
            route('eleves.index'),
            route('cahiers_cotes.index'),
            route('notes.index'),
            route('bulletins.index'),
        ] as $url) {
            $this->actingAs($accountant)
                ->get($url)
                ->assertForbidden();
        }
    }

    public function test_secretary_cannot_access_finance_or_administration(): void
    {
        $secretary = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);

        foreach ([
            route('users.index'),
            route('activity_logs.index'),
            route('backups.index'),
            route('paiements_frais_scolaires.index'),
            route('etats_financiers.index'),
        ] as $url) {
            $this->actingAs($secretary)
                ->get($url)
                ->assertForbidden();
        }
    }

    public function test_accountant_can_manage_finance_but_cannot_access_school_modules(): void
    {
        $this->createFinanceTables();

        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);

        $this->actingAs($accountant)
            ->get(route('paiements_frais_scolaires.index'))
            ->assertOk();

        $this->actingAs($accountant)
            ->get(route('eleves.index'))
            ->assertForbidden();
    }

    public function test_prefect_has_read_only_finance_access(): void
    {
        $this->createFinanceTables();

        $prefect = User::factory()->create([
            'role' => UserRole::Prefect,
        ]);

        $this->actingAs($prefect)
            ->get(route('paiements_frais_scolaires.index'))
            ->assertOk();

        $this->actingAs($prefect)
            ->get(route('paiements_frais_scolaires.create'))
            ->assertForbidden();
    }

    public function test_only_administrator_can_manage_users(): void
    {
        foreach ([UserRole::Prefect, UserRole::Secretary, UserRole::Accountant, UserRole::Teacher, UserRole::Student] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('users.index'))
                ->assertForbidden();
        }

        $this->actingAs(User::factory()->create([
            'role' => UserRole::Administrator,
        ]))
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_statistics_are_available_to_operational_roles(): void
    {
        foreach ([UserRole::Administrator, UserRole::Prefect, UserRole::Secretary, UserRole::Accountant] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('statistiques.index'))
                ->assertOk();
        }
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
