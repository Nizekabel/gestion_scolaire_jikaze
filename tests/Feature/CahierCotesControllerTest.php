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

class CahierCotesControllerTest extends CahierCotesTestCase
{
    public function test_guest_is_redirected_to_sign_in_for_the_gradebook(): void
    {
        $this->get(route('cahiers_cotes.index'))
            ->assertRedirect(route('connexion'));
    }

    public function test_signed_in_user_can_sign_out_from_the_gradebook(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(true);

        $this->get(route('cahiers_cotes.show', [
            $data['annee'],
            $data['classe'],
            $data['matiere'],
        ]))
            ->assertOk()
            ->assertDontSee('Connexion')
            ->assertSee('Déconnexion')
            ->assertDontSee('Se déconnecter');
    }

    public function test_gradebook_groups_dynamic_assessments_and_marks_missing_scores_as_provisional(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(true);

        $interrogation = $this->creerEvaluation($data, 1, 'Interrogation', 'IE 1', 5);
        $devoir = $this->creerEvaluation($data, 1, 'Devoir', 'Devoir 1', 15);
        $nonNote = $this->creerEvaluation($data, 1, 'Autre', 'Travail non noté', 10);
        $examen = $this->creerEvaluation($data, 2, 'Examen', 'Examen semestriel', 20);

        Note::create([
            'evaluation_id' => $interrogation->id,
            'inscription_id' => $data['inscription']->id,
            'note' => 0,
        ]);
        Note::create([
            'evaluation_id' => $devoir->id,
            'inscription_id' => $data['inscription']->id,
            'note' => 12,
        ]);
        Note::create([
            'evaluation_id' => $examen->id,
            'inscription_id' => $data['inscription']->id,
            'note' => 10,
        ]);

        $response = $this->get(route('cahiers_cotes.show', [
            $data['annee'],
            $data['classe'],
            $data['matiere'],
        ]));

        $response->assertOk()
            ->assertSee('IE 1')
            ->assertSee('Devoir 1')
            ->assertSee($nonNote->titre)
            ->assertSee('Examen semestriel')
            ->assertSee('0.00')
            ->assertSee('6,00')
            ->assertSee('11,00')
            ->assertSee('Provisoire')
            ->assertSee('—');
    }

    public function test_gradebook_keeps_raw_period_totals_when_conversion_is_disabled(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(false);

        $evaluation = $this->creerEvaluation($data, 1, 'Devoir', 'Devoir brut', 20);

        Note::create([
            'evaluation_id' => $evaluation->id,
            'inscription_id' => $data['inscription']->id,
            'note' => 8,
        ]);

        $this->get(route('cahiers_cotes.show', [
            $data['annee'],
            $data['classe'],
            $data['matiere'],
        ]))
            ->assertOk()
            ->assertSee('8,00')
            ->assertDontSee('Total période I / 10');
    }

    public function test_gradebook_print_layout_uses_one_landscape_a4_page(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(false);

        $this->get(route('cahiers_cotes.show', [
            $data['annee'],
            $data['classe'],
            $data['matiere'],
        ]))
            ->assertOk()
            ->assertSee('@page', false)
            ->assertSee('size: A4 landscape', false)
            ->assertSee('table-layout: fixed', false)
            ->assertSee('break-inside: avoid', false)
            ->assertSee('overflow: hidden', false);
    }

    public function test_gradebook_does_not_apply_assessment_coefficients_to_period_totals(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(false);

        $evaluationSansCoefficient = $this->creerEvaluation(
            $data,
            1,
            'Devoir',
            'Devoir coefficient normal',
            10
        );
        $evaluationAvecCoefficient = $this->creerEvaluation(
            $data,
            1,
            'Devoir',
            'Devoir coefficient élevé',
            10
        );
        $evaluationAvecCoefficient->update(['coefficient' => 8]);

        Note::create([
            'evaluation_id' => $evaluationSansCoefficient->id,
            'inscription_id' => $data['inscription']->id,
            'note' => 8,
        ]);
        Note::create([
            'evaluation_id' => $evaluationAvecCoefficient->id,
            'inscription_id' => $data['inscription']->id,
            'note' => 6,
        ]);

        $this->get(route('cahiers_cotes.show', [
            $data['annee'],
            $data['classe'],
            $data['matiere'],
        ]))
            ->assertOk()
            ->assertSee('14,00');
    }

    public function test_gradebook_can_be_exported_to_excel(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(false);

        $this->get(route('cahiers_cotes.exporter', [
            $data['annee'],
            $data['classe'],
            $data['matiere'],
        ]))
            ->assertOk()
            ->assertDownload();
    }

    public function test_gradebook_list_shows_subjects_assigned_to_the_selected_class(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(true);

        $this->get(route('cahiers_cotes.index', [
            'annee_scolaire_id' => $data['annee']->id,
            'classe_id' => $data['classe']->id,
        ]))
            ->assertOk()
            ->assertSee('Mathématiques')
            ->assertSee('Ouvrir le cahier')
            ->assertSee('class="table table-striped table-hover align-middle mb-0"', false)
            ->assertSee('class="badge text-bg-primary"', false);
    }

    public function test_gradebook_rejects_a_subject_not_assigned_to_the_class(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(true);
        $autreNiveau = Niveau::create([
            'nom' => 'Cinquième',
            'ordre' => 2,
            'statut' => true,
        ]);
        $autreClasse = Classe::create([
            'niveau_id' => $autreNiveau->id,
            'nom' => '5e A',
            'statut' => true,
        ]);

        $this->get(route('cahiers_cotes.show', [
            $data['annee'],
            $autreClasse,
            $data['matiere'],
        ]))->assertNotFound();
    }

    public function test_existing_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'direction@jikaze.test',
            'password' => 'secret-password',
        ]);

        $this->get(route('connexion'))
            ->assertOk()
            ->assertSee('Se connecter')
            ->assertSee('Nom d’utilisateur ou e-mail')
            ->assertSee('/css/app-shell.css')
            ->assertDontSee('appSidebar');

        $this->post(route('connexion.store'), [
            'login' => $user->email,
            'password' => 'secret-password',
        ])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('deconnexion'))
            ->assertRedirect(route('accueil'));
        $this->assertGuest();
    }

    private function creerStructure(bool $conversionSurDix): array
    {
        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);

        $periodes = [
            [1, 1, '2026-09-01', '2026-10-15'],
            [2, 1, '2026-10-16', '2026-12-20'],
            [3, 2, '2027-01-10', '2027-03-15'],
            [4, 2, '2027-03-16', '2027-06-30'],
        ];

        foreach ($periodes as [$numero, $semestre, $debut, $fin]) {
            PeriodeScolaire::create([
                'annee_scolaire_id' => $annee->id,
                'numero' => $numero,
                'semestre' => $semestre,
                'nom' => "Période {$numero}",
                'date_debut' => $debut,
                'date_fin' => $fin,
                'statut' => true,
            ]);
        }

        $niveau = Niveau::create([
            'nom' => 'Sixième',
            'ordre' => 1,
            'statut' => true,
        ]);
        $classe = Classe::create([
            'niveau_id' => $niveau->id,
            'nom' => '6e A',
            'statut' => true,
        ]);
        $matiere = Matiere::create([
            'code' => 'MAT',
            'nom' => 'Mathématiques',
            'conversion_sur_dix' => $conversionSurDix,
            'statut' => true,
        ]);
        $niveau->matieres()->attach($matiere);

        $eleve = Eleve::create([
            'nom' => 'Nsimba',
            'prenom' => 'Aline',
            'sexe' => 'F',
            'classe_id' => $classe->id,
            'statut' => true,
        ]);
        $inscription = Inscription::create([
            'eleve_id' => $eleve->id,
            'classe_id' => $classe->id,
            'annee_scolaire_id' => $annee->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);

        return compact('annee', 'classe', 'matiere', 'inscription');
    }

    private function creerEvaluation(
        array $data,
        int $numeroPeriode,
        string $type,
        string $titre,
        int $bareme
    ): Evaluation {
        $periode = PeriodeScolaire::query()
            ->where('annee_scolaire_id', $data['annee']->id)
            ->where('numero', $numeroPeriode)
            ->firstOrFail();

        return Evaluation::create([
            'periode_scolaire_id' => $periode->id,
            'classe_id' => $data['classe']->id,
            'matiere_id' => $data['matiere']->id,
            'titre' => $titre,
            'type' => $type,
            'date_evaluation' => $periode->date_debut,
            'bareme' => $bareme,
            'coefficient' => 1,
            'statut' => true,
        ]);
    }
}
