<?php

namespace Tests\Feature;

use App\Models\AffectationEnseignant;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Evaluation;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\PeriodeScolaire;
use App\Models\User;
use App\UserRole;

class NoteControllerTest extends CahierCotesTestCase
{
    public function test_index_filters_evaluations_by_the_selected_class(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerStructure();
        $this->creerEvaluation($donnees, $donnees['classeA'], 'Évaluation classe A');
        $this->creerEvaluation($donnees, $donnees['classeB'], 'Évaluation classe B');

        $this->get(route('notes.index', ['classe_id' => $donnees['classeA']->id]))
            ->assertOk()
            ->assertSee('Évaluation classe A')
            ->assertDontSee('Évaluation classe B')
            ->assertSee('value="'.$donnees['classeA']->id.'" selected', false)
            ->assertSee('Réinitialiser');
    }

    public function test_index_shows_evaluations_from_all_classes_without_a_filter(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerStructure();
        $this->creerEvaluation($donnees, $donnees['classeA'], 'Évaluation classe A');
        $this->creerEvaluation($donnees, $donnees['classeB'], 'Évaluation classe B');

        $this->get(route('notes.index'))
            ->assertOk()
            ->assertSee('Évaluation classe A')
            ->assertSee('Évaluation classe B');
    }

    public function test_index_filters_evaluations_by_the_selected_subject(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerStructure();
        $autreMatiere = $this->creerMatiere('SCI', 'Sciences');
        $this->creerEvaluation($donnees, $donnees['classeA'], 'Évaluation mathématique');
        $this->creerEvaluation(
            $donnees,
            $donnees['classeA'],
            'Évaluation scientifique',
            $autreMatiere
        );

        $this->get(route('notes.index', ['matiere_id' => $autreMatiere->id]))
            ->assertOk()
            ->assertSee('Évaluation scientifique')
            ->assertDontSee('Évaluation mathématique')
            ->assertSee('value="'.$autreMatiere->id.'"', false)
            ->assertSee('selected', false);
    }

    public function test_teacher_subject_filter_only_shows_assigned_subjects_and_evaluations(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        $donnees = $this->creerStructure();
        $autreMatiere = $this->creerMatiere('SCI', 'Sciences');
        AffectationEnseignant::create([
            'user_id' => $teacher->id,
            'classe_id' => $donnees['classeA']->id,
            'matiere_id' => $donnees['matiere']->id,
        ]);
        $this->creerEvaluation($donnees, $donnees['classeA'], 'Évaluation affectée');
        $this->creerEvaluation(
            $donnees,
            $donnees['classeA'],
            'Évaluation non affectée',
            $autreMatiere
        );

        $this->actingAs($teacher)
            ->get(route('notes.index'))
            ->assertOk()
            ->assertSee('Évaluation affectée')
            ->assertDontSee('Évaluation non affectée')
            ->assertSee($donnees['matiere']->nom)
            ->assertDontSee($autreMatiere->nom);
    }

    public function test_index_keeps_selected_class_and_subject_in_pagination_links(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerStructure();

        for ($numero = 1; $numero <= 16; $numero++) {
            $this->creerEvaluation(
                $donnees,
                $donnees['classeA'],
                "Évaluation {$numero}"
            );
        }

        $urlPageSuivante = route('notes.index', [
            'classe_id' => $donnees['classeA']->id,
            'matiere_id' => $donnees['matiere']->id,
            'page' => 2,
        ]);

        $this->get(route('notes.index', [
            'classe_id' => $donnees['classeA']->id,
            'matiere_id' => $donnees['matiere']->id,
        ]))
            ->assertOk()
            ->assertSee($urlPageSuivante);
    }

    /**
     * @return array{annee: AnneeScolaire, periode: PeriodeScolaire, classeA: Classe, classeB: Classe, matiere: Matiere}
     */
    private function creerStructure(): array
    {
        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-07-02',
            'statut' => true,
        ]);
        $periode = PeriodeScolaire::create([
            'annee_scolaire_id' => $annee->id,
            'numero' => 1,
            'semestre' => 1,
            'nom' => '1ère période',
            'date_debut' => '2026-09-01',
            'date_fin' => '2026-11-04',
            'statut' => true,
        ]);
        $niveau = Niveau::create([
            'nom' => '7ème EB',
            'ordre' => 1,
            'statut' => true,
        ]);
        $classeA = Classe::create([
            'niveau_id' => $niveau->id,
            'nom' => '7ème EB A',
            'statut' => true,
        ]);
        $classeB = Classe::create([
            'niveau_id' => $niveau->id,
            'nom' => '7ème EB B',
            'statut' => true,
        ]);
        $matiere = Matiere::create([
            'code' => 'MAT',
            'nom' => 'Mathématiques',
            'conversion_sur_dix' => true,
            'statut' => true,
        ]);

        return compact('annee', 'periode', 'classeA', 'classeB', 'matiere');
    }

    /**
     * @param  array{annee: AnneeScolaire, periode: PeriodeScolaire, classeA: Classe, classeB: Classe, matiere: Matiere}  $donnees
     */
    private function creerEvaluation(
        array $donnees,
        Classe $classe,
        string $titre,
        ?Matiere $matiere = null
    ): Evaluation {
        return Evaluation::create([
            'periode_scolaire_id' => $donnees['periode']->id,
            'classe_id' => $classe->id,
            'matiere_id' => ($matiere ?? $donnees['matiere'])->id,
            'titre' => $titre,
            'type' => 'Devoir',
            'date_evaluation' => $donnees['periode']->date_debut,
            'bareme' => 20,
            'coefficient' => 1,
            'statut' => true,
        ]);
    }

    private function creerMatiere(string $code, string $nom): Matiere
    {
        return Matiere::create([
            'code' => $code,
            'nom' => $nom,
            'conversion_sur_dix' => true,
            'statut' => true,
        ]);
    }
}
