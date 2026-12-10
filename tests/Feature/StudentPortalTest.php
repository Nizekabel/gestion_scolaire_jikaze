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
use App\Notifications\RoleNotification;
use App\UserRole;
use Database\Seeders\StudentAccountSeeder;
use Illuminate\Support\Facades\Hash;

class StudentPortalTest extends CahierCotesTestCase
{
    public function test_student_dashboard_displays_personal_summary_and_profile(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-DASHBOARD-0001');
        [$inscription, $matiere] = $this->createResults($eleve);
        $evaluation = $this->createEvaluation($inscription, $matiere, 'Résultat du tableau de bord');
        Note::create([
            'evaluation_id' => $evaluation->id,
            'inscription_id' => $inscription->id,
            'note' => 16,
        ]);
        $student->update(['must_change_password' => false]);

        $this->actingAs($student)
            ->get(route('eleve.dashboard'))
            ->assertOk()
            ->assertSee('Pourcentage scolaire')
            ->assertSee('Place dans la classe')
            ->assertSee('Derniers résultats')
            ->assertSee('Date de naissance')
            ->assertSee('Lieu de naissance')
            ->assertSee('Sexe')
            ->assertSee('Résultat du tableau de bord')
            ->assertSee('16,00');

        $this->actingAs($student)
            ->get(route('eleve.profile'))
            ->assertOk()
            ->assertSee($eleve->matricule)
            ->assertSee($student->email)
            ->assertSee('Mon code personnel');
    }

    public function test_student_notifications_are_personal_and_can_be_marked_as_read(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-NOTIFICATION-0001');
        $student->update(['must_change_password' => false]);
        $student->notify(new RoleNotification(
            'Résultat disponible',
            'Une nouvelle note est disponible.',
            'success',
            route('eleve.notes')
        ));

        $this->actingAs($student)
            ->get(route('eleve.notifications'))
            ->assertOk()
            ->assertSee('Une nouvelle note est disponible.');

        $notification = $student->notifications()->firstOrFail();

        $this->actingAs($student)
            ->patch(route('eleve.notifications.read', $notification->id))
            ->assertRedirect(route('eleve.notes'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_saving_notes_notifies_the_concerned_student(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        [$student, $eleve] = $this->createStudent('JIK-NOTE-NOTIFICATION-0001');
        [$inscription, $matiere] = $this->createResults($eleve);
        $evaluation = $this->createEvaluation($inscription, $matiere, 'Note notifiée');

        $this->actingAs($administrator)
            ->post(route('notes.store'), [
                'evaluation_id' => $evaluation->id,
                'notes' => [
                    $inscription->id => 14,
                ],
            ])
            ->assertRedirect(route('notes.create', ['evaluation_id' => $evaluation->id]));

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $student->id,
        ]);
    }

    public function test_all_existing_students_receive_a_default_account_without_resetting_existing_accounts(): void
    {
        $eleve = $this->createUnlinkedStudent('JIK-SEED-0001');
        $existingStudent = User::factory()->create([
            'password' => 'custom-code',
            'role' => UserRole::Student,
            'eleve_id' => $eleve->id,
            'must_change_password' => false,
        ]);

        $secondEleve = $this->createUnlinkedStudent('JIK-SEED-0002');

        $this->seed(StudentAccountSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertTrue(Hash::check('custom-code', $existingStudent->fresh()->password));
        $this->assertFalse($existingStudent->fresh()->must_change_password);
        $this->assertSame($eleve->matricule, $existingStudent->fresh()->username);

        $account = User::query()->where('eleve_id', $secondEleve->id)->firstOrFail();

        $this->assertSame(UserRole::Student, $account->role);
        $this->assertTrue($account->must_change_password);
        $this->assertTrue(Hash::check('1234', $account->password));
        $this->assertSame($secondEleve->matricule, $account->username);
    }

    public function test_student_account_is_created_automatically_during_registration(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $eleve = $this->createUnlinkedStudent('JIK-INSCRIPTION-0001');
        $year = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);

        $this->actingAs($administrator)
            ->post(route('inscriptions.store'), [
                'eleve_id' => $eleve->id,
                'classe_id' => $eleve->classe_id,
                'date_inscription' => '2026-09-01',
            ])
            ->assertRedirect(route('inscriptions.index'));

        $account = User::query()->where('eleve_id', $eleve->id)->firstOrFail();

        $this->assertDatabaseHas('inscriptions', [
            'eleve_id' => $eleve->id,
            'annee_scolaire_id' => $year->id,
            'statut' => 'active',
        ]);
        $this->assertSame(UserRole::Student, $account->role);
        $this->assertTrue($account->must_change_password);
        $this->assertTrue(Hash::check('1234', $account->password));
        $this->assertSame($eleve->matricule, $account->username);
    }

    public function test_demo_student_accounts_can_use_their_data_without_forcing_a_password_change(): void
    {
        $eleve = $this->createUnlinkedStudent('DEMO-NK-2026-9999');
        $student = User::factory()->create([
            'username' => $eleve->matricule,
            'password' => '1234',
            'role' => UserRole::Student,
            'eleve_id' => $eleve->id,
            'must_change_password' => true,
        ]);

        $this->seed(StudentAccountSeeder::class);

        $this->assertFalse($student->fresh()->must_change_password);
        $this->assertTrue(Hash::check('1234', $student->fresh()->password));
    }

    public function test_existing_jik_demo_student_account_can_access_its_results(): void
    {
        $eleve = $this->createUnlinkedStudent('JIK-2026-0005');
        $student = User::factory()->create([
            'username' => $eleve->matricule,
            'password' => '1234',
            'role' => UserRole::Student,
            'eleve_id' => $eleve->id,
            'must_change_password' => true,
        ]);

        $this->seed(StudentAccountSeeder::class);

        $this->assertFalse($student->fresh()->must_change_password);
        $this->assertTrue(Hash::check('1234', $student->fresh()->password));
    }

    public function test_student_logs_in_with_matricule_and_must_change_initial_code(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-TEST-0001');

        $this->post(route('eleve.login.store'), [
            'matricule' => $eleve->matricule,
            'password' => 'initial-code',
        ])
            ->assertRedirect(route('eleve.password.edit'));

        $this->assertAuthenticatedAs($student);
        $this->assertTrue($student->fresh()->must_change_password);
    }

    public function test_student_can_change_initial_code_and_access_personal_results(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-TEST-0002');
        [$inscription, $matiere] = $this->createResults($eleve);
        $evaluation = $this->createEvaluation($inscription, $matiere, 'Évaluation personnelle');
        Note::create([
            'evaluation_id' => $evaluation->id,
            'inscription_id' => $inscription->id,
            'note' => 15,
        ]);

        $this->actingAs($student)
            ->put(route('eleve.password.update'), [
                'current_password' => 'initial-code',
                'password' => 'new-secure-code',
                'password_confirmation' => 'new-secure-code',
            ])
            ->assertRedirect(route('eleve.dashboard'));

        $student->refresh();

        $this->assertFalse($student->must_change_password);
        $this->assertTrue(Hash::check('new-secure-code', $student->password));

        $this->get(route('eleve.notes'))
            ->assertOk()
            ->assertSee('Évaluation personnelle')
            ->assertSee('15,00');
    }

    public function test_student_cannot_see_another_students_results(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-TEST-0003');
        [$inscription, $matiere] = $this->createResults($eleve);
        $ownEvaluation = $this->createEvaluation($inscription, $matiere, 'Résultat propre');
        Note::create([
            'evaluation_id' => $ownEvaluation->id,
            'inscription_id' => $inscription->id,
            'note' => 12,
        ]);

        [$otherStudent, $otherEleve] = $this->createStudent('JIK-TEST-0004');
        [$otherInscription, $otherMatiere] = $this->createResults($otherEleve);
        $otherEvaluation = $this->createEvaluation($otherInscription, $otherMatiere, 'Résultat autre élève');
        Note::create([
            'evaluation_id' => $otherEvaluation->id,
            'inscription_id' => $otherInscription->id,
            'note' => 18,
        ]);
        $student->update(['must_change_password' => false]);
        $otherStudent->update(['must_change_password' => false]);

        $this->actingAs($student)
            ->get(route('eleve.notes'))
            ->assertOk()
            ->assertSee('Résultat propre')
            ->assertDontSee('Résultat autre élève');

        $this->actingAs($student)
            ->get(route('eleve.bulletin'))
            ->assertOk()
            ->assertSee($eleve->nom)
            ->assertDontSee($otherEleve->matricule);
    }

    public function test_student_dashboard_uses_current_class_when_no_active_enrollment_exists(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-NO-ENROLLMENT-0001');
        $student->update(['must_change_password' => false]);

        $this->actingAs($student)
            ->get(route('eleve.dashboard'))
            ->assertOk()
            ->assertSee($eleve->matricule)
            ->assertSee($eleve->classe->nom)
            ->assertSee('Aucun dossier d’inscription actif');
    }

    public function test_student_cannot_use_administration_login_or_routes(): void
    {
        [$student, $eleve] = $this->createStudent('JIK-TEST-0005');
        $student->update(['must_change_password' => false]);

        $this->from(route('connexion'))
            ->post(route('connexion.store'), [
                'login' => $eleve->matricule,
                'password' => 'initial-code',
            ])
            ->assertRedirect(route('connexion'))
            ->assertSessionHasErrors('login');

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('eleves.index'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('finance.dashboard'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('teacher.dashboard'))
            ->assertForbidden();
    }

    /**
     * @return array{0: User, 1: Eleve}
     */
    private function createStudent(string $matricule): array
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
        $eleve = Eleve::create([
            'matricule' => $matricule,
            'nom' => 'Eleve',
            'postnom' => 'Test',
            'prenom' => $matricule,
            'sexe' => 'F',
            'classe_id' => $class->id,
            'statut' => true,
        ]);
        $student = User::factory()->create([
            'name' => "Élève {$matricule}",
            'username' => null,
            'email' => strtolower(str_replace('-', '.', $matricule)).'@eleve.test',
            'password' => 'initial-code',
            'role' => UserRole::Student,
            'is_active' => true,
            'eleve_id' => $eleve->id,
            'must_change_password' => true,
        ]);

        return [$student, $eleve];
    }

    private function createUnlinkedStudent(string $matricule): Eleve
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

        $eleve = Eleve::create([
            'nom' => 'Eleve',
            'postnom' => 'Test',
            'prenom' => $matricule,
            'sexe' => 'F',
            'classe_id' => $class->id,
            'statut' => true,
        ]);
        $eleve->matricule = $matricule;
        $eleve->save();

        return $eleve;
    }

    /**
     * @return array{0: Inscription, 1: Matiere}
     */
    private function createResults(Eleve $eleve): array
    {
        $year = AnneeScolaire::query()->firstOrCreate(
            ['nom' => '2026-2027'],
            [
                'date_debut' => '2026-09-01',
                'date_fin' => '2027-06-30',
                'statut' => true,
            ]
        );
        $period = PeriodeScolaire::query()->firstOrCreate(
            [
                'annee_scolaire_id' => $year->id,
                'numero' => 1,
            ],
            [
                'semestre' => 1,
                'nom' => 'Période 1',
                'date_debut' => '2026-09-01',
                'date_fin' => '2026-10-15',
                'statut' => true,
            ]
        );
        $subject = Matiere::create([
            'code' => 'MAT-'.$eleve->id,
            'nom' => 'Matière '.$eleve->id,
            'conversion_sur_dix' => false,
            'statut' => true,
        ]);
        $eleve->classe->niveau->matieres()->attach($subject);
        $inscription = Inscription::create([
            'eleve_id' => $eleve->id,
            'classe_id' => $eleve->classe_id,
            'annee_scolaire_id' => $year->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);

        $eleve->setRelation('activePeriod', $period);

        return [$inscription, $subject];
    }

    private function createEvaluation(
        Inscription $inscription,
        Matiere $subject,
        string $title
    ): Evaluation {
        $period = PeriodeScolaire::query()
            ->where('annee_scolaire_id', $inscription->annee_scolaire_id)
            ->where('numero', 1)
            ->firstOrFail();

        return Evaluation::create([
            'periode_scolaire_id' => $period->id,
            'classe_id' => $inscription->classe_id,
            'matiere_id' => $subject->id,
            'titre' => $title,
            'type' => 'Devoir',
            'date_evaluation' => $period->date_debut,
            'bareme' => 20,
            'coefficient' => 1,
            'statut' => true,
        ]);
    }
}
