<?php

namespace Tests\Feature;

use App\Models\AffectationEnseignant;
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

class TeacherAssignmentTest extends CahierCotesTestCase
{
    public function test_teacher_dashboard_displays_personal_pedagogical_summary(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$assignedClass, $assignedSubject] = $this->createAssignedPair();
        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $assignedClass->id,
            'matiere_id' => $assignedSubject->id,
        ]);
        [$year, $period] = $this->createPeriod();
        $student = Eleve::create([
            'nom' => 'Kavira',
            'prenom' => 'Alice',
            'sexe' => 'F',
            'classe_id' => $assignedClass->id,
            'statut' => true,
        ]);
        $inscription = Inscription::create([
            'eleve_id' => $student->id,
            'classe_id' => $assignedClass->id,
            'annee_scolaire_id' => $year->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);
        $evaluation = $this->createEvaluation(
            $year,
            $period,
            $assignedClass,
            $assignedSubject
        );
        Note::create([
            'evaluation_id' => $evaluation->id,
            'inscription_id' => $inscription->id,
            'note' => 15,
        ]);

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Mes enseignements')
            ->assertSee('Élèves concernés')
            ->assertSee('Progression des notes')
            ->assertSee('Évaluations programmées')
            ->assertSee('Dernières saisies de notes')
            ->assertSee('15,00');
    }

    public function test_teacher_dashboard_hides_notes_for_unassigned_class_and_subject_pairs(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$classA, $subjectA] = $this->createAssignedPair();
        [$classB, $subjectB] = $this->createAssignedPair('Autre');
        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $classA->id,
            'matiere_id' => $subjectA->id,
        ]);
        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $classB->id,
            'matiere_id' => $subjectB->id,
        ]);
        [$year, $period] = $this->createPeriod();
        $student = Eleve::create([
            'nom' => 'Kabeya',
            'prenom' => 'Élève',
            'sexe' => 'M',
            'classe_id' => $classA->id,
            'statut' => true,
        ]);
        $inscription = Inscription::create([
            'eleve_id' => $student->id,
            'classe_id' => $classA->id,
            'annee_scolaire_id' => $year->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);
        $evaluationNonAffectee = $this->createEvaluation(
            $year,
            $period,
            $classA,
            $subjectB
        );
        Note::create([
            'evaluation_id' => $evaluationNonAffectee->id,
            'inscription_id' => $inscription->id,
            'note' => 17,
        ]);

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertDontSee($evaluationNonAffectee->titre);
    }

    public function test_teacher_can_create_evaluation_only_for_an_assigned_pair(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$assignedClass, $assignedSubject] = $this->createAssignedPair();
        [$otherClass, $otherSubject] = $this->createAssignedPair('Autre');
        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $assignedClass->id,
            'matiere_id' => $assignedSubject->id,
        ]);
        [$year, $period] = $this->createPeriod();

        $this->actingAs($teacher)
            ->post(route('evaluations.store'), [
                'periode_scolaire_id' => $period->id,
                'classe_id' => $assignedClass->id,
                'matiere_id' => $assignedSubject->id,
                'titre' => 'Évaluation affectée',
                'type' => 'Devoir',
                'date_evaluation' => '2026-09-15',
                'bareme' => 20,
                'coefficient' => 1,
            ])
            ->assertRedirect(route('evaluations.index'));

        $this->assertDatabaseHas('evaluations', [
            'titre' => 'Évaluation affectée',
            'classe_id' => $assignedClass->id,
            'matiere_id' => $assignedSubject->id,
        ]);

        $this->actingAs($teacher)
            ->post(route('evaluations.store'), [
                'periode_scolaire_id' => $period->id,
                'classe_id' => $otherClass->id,
                'matiere_id' => $otherSubject->id,
                'titre' => 'Évaluation non affectée',
                'type' => 'Devoir',
                'date_evaluation' => '2026-09-15',
                'bareme' => 20,
                'coefficient' => 1,
            ])
            ->assertSessionHasErrors('matiere_id');

        $this->assertDatabaseMissing('evaluations', [
            'titre' => 'Évaluation non affectée',
        ]);
    }

    public function test_assigned_teacher_is_notified_when_an_evaluation_is_created(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$class, $subject] = $this->createAssignedPair();
        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $class->id,
            'matiere_id' => $subject->id,
        ]);
        [$year, $period] = $this->createPeriod();

        $this->actingAs($administrator)
            ->post(route('evaluations.store'), [
                'periode_scolaire_id' => $period->id,
                'classe_id' => $class->id,
                'matiere_id' => $subject->id,
                'titre' => 'Évaluation notifiée',
                'type' => 'Devoir',
                'date_evaluation' => '2026-09-15',
                'bareme' => 20,
                'coefficient' => 1,
            ])
            ->assertRedirect(route('evaluations.index'));

        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => User::class,
            'notifiable_id' => $teacher->id,
        ]);
    }

    public function test_administrator_can_assign_a_teacher_to_a_valid_class_and_subject(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$classe, $matiere] = $this->createAssignedPair();

        $this->actingAs($administrator)
            ->post(route('users.assignments.store', $teacher), [
                'classe_id' => $classe->id,
                'matiere_id' => $matiere->id,
            ])
            ->assertRedirect(route('users.edit', $teacher));

        $this->assertDatabaseHas('affectations_enseignants', [
            'user_id' => $teacher->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
        ]);
    }

    public function test_teacher_assignment_form_limits_subjects_to_the_selected_class(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$classe, $matiere] = $this->createAssignedPair();
        $this->createAssignedPair('Autre');

        $this->actingAs($administrator)
            ->get(route('users.edit', $teacher))
            ->assertOk()
            ->assertSee(
                'data-matieres="['.$matiere->id.']"',
                false
            );
    }

    public function test_administrator_can_open_teacher_assignments_from_user_list(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        $anotherTeacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);

        $this->actingAs($administrator)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee(
                'href="'.route('users.edit', $teacher).'#affectations-enseignant"',
                false
            )
            ->assertSee(
                'href="'.route('users.edit', $anotherTeacher).'#affectations-enseignant"',
                false
            )
            ->assertDontSee(
                'href="'.route('users.edit', $accountant).'#affectations-enseignant"',
                false
            )
            ->assertSee('Affecter les cours et classes');
    }

    public function test_invalid_teacher_subject_assignment_returns_a_form_error(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$classe] = $this->createAssignedPair();
        [, $matiereNonLiee] = $this->createAssignedPair('Autre');

        $this->actingAs($administrator)
            ->from(route('users.edit', $teacher))
            ->post(route('users.assignments.store', $teacher), [
                'classe_id' => $classe->id,
                'matiere_id' => $matiereNonLiee->id,
            ])
            ->assertRedirect(route('users.edit', $teacher))
            ->assertSessionHasErrors([
                'matiere_id' => 'Cette matière n’est pas enseignée dans le niveau ou l’option de la classe sélectionnée.',
            ]);

        $this->assertDatabaseMissing('affectations_enseignants', [
            'user_id' => $teacher->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiereNonLiee->id,
        ]);
    }

    public function test_teacher_only_sees_assigned_classes_and_subjects(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$assignedClass, $assignedSubject] = $this->createAssignedPair();
        [$otherClass, $otherSubject] = $this->createAssignedPair('Autre');

        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $assignedClass->id,
            'matiere_id' => $assignedSubject->id,
        ]);

        $this->actingAs($teacher)
            ->get(route('classes.index'))
            ->assertOk()
            ->assertSee($assignedClass->nom)
            ->assertDontSee($otherClass->nom);

        $this->actingAs($teacher)
            ->get(route('matieres.index'))
            ->assertOk()
            ->assertSee($assignedSubject->nom)
            ->assertDontSee($otherSubject->nom);

        $this->actingAs($teacher)
            ->get(route('classes.show', $otherClass))
            ->assertNotFound();

        $this->actingAs($teacher)
            ->get(route('matieres.show', $otherSubject))
            ->assertNotFound();
    }

    public function test_teacher_cannot_open_unassigned_evaluations_notes_or_gradebooks(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        [$assignedClass, $assignedSubject] = $this->createAssignedPair();
        [$otherClass, $otherSubject] = $this->createAssignedPair('Autre');

        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $assignedClass->id,
            'matiere_id' => $assignedSubject->id,
        ]);

        [$year, $period] = $this->createPeriod();
        $assignedEvaluation = $this->createEvaluation(
            $year,
            $period,
            $assignedClass,
            $assignedSubject
        );
        $otherEvaluation = $this->createEvaluation(
            $year,
            $period,
            $otherClass,
            $otherSubject
        );

        $this->actingAs($teacher)
            ->get(route('evaluations.show', $assignedEvaluation))
            ->assertOk();

        $this->actingAs($teacher)
            ->get(route('evaluations.show', $otherEvaluation))
            ->assertNotFound();

        $this->actingAs($teacher)
            ->get(route('notes.create', ['evaluation_id' => $otherEvaluation->id]))
            ->assertNotFound();

        $this->actingAs($teacher)
            ->get(route('cahiers_cotes.show', [$year, $otherClass, $otherSubject]))
            ->assertNotFound();
    }

    /**
     * @return array{0: Classe, 1: Matiere}
     */
    private function createAssignedPair(string $prefix = 'Affectée'): array
    {
        $level = Niveau::create([
            'nom' => "{$prefix} niveau",
            'ordre' => Niveau::query()->count() + 1,
            'statut' => true,
        ]);
        $class = Classe::create([
            'niveau_id' => $level->id,
            'nom' => "{$prefix} classe",
            'statut' => true,
        ]);
        $subject = Matiere::create([
            'code' => strtoupper(substr($prefix, 0, 3)).'-TEST',
            'nom' => "{$prefix} matière",
            'conversion_sur_dix' => false,
            'statut' => true,
        ]);
        $level->matieres()->attach($subject);

        return [$class, $subject];
    }

    /**
     * @return array{0: AnneeScolaire, 1: PeriodeScolaire}
     */
    private function createPeriod(): array
    {
        $year = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);
        $period = PeriodeScolaire::create([
            'annee_scolaire_id' => $year->id,
            'numero' => 1,
            'semestre' => 1,
            'nom' => 'Période 1',
            'date_debut' => '2026-09-01',
            'date_fin' => '2026-10-15',
            'statut' => true,
        ]);

        return [$year, $period];
    }

    private function createEvaluation(
        AnneeScolaire $year,
        PeriodeScolaire $period,
        Classe $class,
        Matiere $subject
    ): Evaluation {
        return Evaluation::create([
            'periode_scolaire_id' => $period->id,
            'classe_id' => $class->id,
            'matiere_id' => $subject->id,
            'titre' => "Évaluation {$subject->nom}",
            'type' => 'Devoir',
            'date_evaluation' => $period->date_debut,
            'bareme' => 20,
            'coefficient' => 1,
            'statut' => true,
        ]);
    }
}
