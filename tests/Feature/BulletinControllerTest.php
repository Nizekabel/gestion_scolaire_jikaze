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
use App\Models\Option;
use App\Models\PeriodeScolaire;
use App\Models\Section;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class BulletinControllerTest extends CahierCotesTestCase
{
    public function test_guest_is_redirected_to_sign_in_from_the_bulletin_list(): void
    {
        $this->get(route('bulletins.index'))
            ->assertRedirect(route('connexion'));
    }

    public function test_guest_is_redirected_to_sign_in_from_an_individual_bulletin(): void
    {
        $data = $this->creerStructure();

        $this->get(route('bulletins.show', [
            $data['annee'],
            $data['classe'],
            $data['inscription'],
        ]))
            ->assertRedirect(route('connexion'));
    }

    public function test_bulletin_list_only_shows_active_enrollments_for_the_selected_year_and_class(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure();
        $autreClasse = Classe::create([
            'niveau_id' => $data['niveau']->id,
            'option_id' => $data['option']->id,
            'nom' => '6e B',
            'statut' => true,
        ]);
        $autreAnnee = AnneeScolaire::create([
            'nom' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-06-30',
            'statut' => false,
        ]);

        $inscriptionMemeClasse = $data['inscription'];
        $this->creerInscription($data['annee'], $autreClasse, 'Kanku', 'Benoit');
        $this->creerInscription($autreAnnee, $data['classe'], 'Mbuyi', 'Chantal');
        $this->creerInscription($data['annee'], $data['classe'], 'Ilunga', 'David', 'inactive');

        $this->get(route('bulletins.index', [
            'annee_scolaire_id' => $data['annee']->id,
            'classe_id' => $data['classe']->id,
        ]))
            ->assertOk()
            ->assertSee('Aline')
            ->assertDontSee('Benoit')
            ->assertDontSee('Chantal')
            ->assertDontSee('David')
            ->assertSee(route('bulletins.show', [
                $data['annee'],
                $data['classe'],
                $inscriptionMemeClasse,
            ]));
    }

    public function test_bulletin_updates_with_new_scores_and_ranks_the_class_provisionally(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure();
        $autreInscription = $this->creerInscription(
            $data['annee'],
            $data['classe'],
            'Mukendi',
            'Benoit'
        );
        $periodeUn = $this->creerEvaluation($data, 1, 'Interrogation', 'Interrogation I', 20);
        $evaluationSansNote = $this->creerEvaluation(
            $data,
            1,
            'Devoir',
            'Devoir encore sans note',
            20
        );
        $this->enregistrerNote($periodeUn, $data['inscription'], 8);
        $this->enregistrerNote($periodeUn, $autreInscription, 10);

        $this->get(route('bulletins.show', [
            $data['annee'],
            $data['classe'],
            $data['inscription'],
        ]))
            ->assertOk()
            ->assertSee('8,00')
            ->assertSee('20,00 %')
            ->assertSee('2 / 2')
            ->assertDontSee('provisoire')
            ->assertSee('Des notes restent à saisir')
            ->assertSee('—')
            ->assertSee('Bulletin scolaire')
            ->assertSee('Imprimer le bulletin (A4 portrait)')
            ->assertSee('RÉPUBLIQUE DÉMOCRATIQUE DU CONGO')
            ->assertSeeText('MINISTÈRE DE L\'ÉDUCATION NATIONALE ET NOUVELLE CITOYENNETÉ')
            ->assertSee('PROVINCE ÉDUCATIONNELLE DU NORD-KIVU')
            ->assertSee('SOUS-DIVISION :')
            ->assertSee('INSTITUT JIKAZE')
            ->assertSee('ENSEIGNEMENT SECONDAIRE')
            ->assertSee('Kiwanja – Quartier Buturande')
            ->assertSee('Année scolaire : 2026-2027 — Classe : 6e A')
            ->assertSee('drapeau-rdc.svg')
            ->assertSee('Espace réservé au sceau')
            ->assertSee('MAXIMA')
            ->assertDontSee('/ 40,00')
            ->assertSee('Commerciale et gestion')
            ->assertSee('Section commerciale')
            ->assertDontSee('01/09/2026')
            ->assertDontSee('Sans conversion sur 10');

        $periodeDeux = $this->creerEvaluation(
            $data,
            2,
            'Devoir',
            'Devoir période II',
            20
        );
        $periodeDeux->update(['coefficient' => 8]);
        $examenSemestreUn = $this->creerEvaluation(
            $data,
            2,
            'Examen',
            'Examen semestriel I',
            20
        );
        $this->enregistrerNote($periodeDeux, $data['inscription'], 14);
        $this->enregistrerNote($periodeDeux, $autreInscription, 10);
        $this->enregistrerNote($evaluationSansNote, $data['inscription'], 12);
        $this->enregistrerNote($evaluationSansNote, $autreInscription, 9);
        $this->enregistrerNote($examenSemestreUn, $data['inscription'], 15);
        $this->enregistrerNote($examenSemestreUn, $autreInscription, 12);

        $this->get(route('bulletins.show', [
            $data['annee'],
            $data['classe'],
            $data['inscription'],
        ]))
            ->assertOk()
            ->assertSee('49,00')
            ->assertSee('80,00')
            ->assertDontSee('/ 80,00')
            ->assertSee('61,25 %')
            ->assertSee('1 / 2')
            ->assertSee('Examen S1')
            ->assertSee('Période IV')
            ->assertSee('Total général — toutes matières')
            ->assertSee('Les coefficients des évaluations ne sont pas utilisés.')
            ->assertSee('Résultats généraux')
            ->assertSee('Maxima généraux')
            ->assertSee('80,00 points')
            ->assertSee('Totaux des points obtenus')
            ->assertSee('49,00 points')
            ->assertSee('Pourcentage général')
            ->assertSee('61,25 %')
            ->assertSee('Place dans la classe / effectif total')
            ->assertSee('Application')
            ->assertSee('Conduite')
            ->assertSee('Non renseignée dans l’application')
            ->assertSee('Décision du conseil de classe')
            ->assertSee('Aucune décision n’est enregistrée et validée')
            ->assertSee('Passe dans la classe supérieure')
            ->assertSee('Double la classe')
            ->assertSee('A échoué')
            ->assertSee('Est soumis au repêchage en')
            ->assertSee('Fait à Kiwanja, le')
            ->assertSee('Signature de l’élève')
            ->assertSee('Signature du titulaire de classe')
            ->assertSee('Nom et signature du préfet des études ou du chef d’établissement')
            ->assertSee('Sceau officiel de l’Institut JIKAZE')
            ->assertSee('INSTITUT JIKAZE – Kiwanja, quartier Buturande');
    }

    public function test_bulletin_displays_the_student_profile_photo_in_the_seal_space(): void
    {
        Storage::fake('public');
        $data = $this->creerStructure();

        User::factory()->create([
            'eleve_id' => $data['inscription']->eleve_id,
            'avatar_path' => 'avatars/eleve-test.jpg',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('bulletins.show', [
                $data['annee'],
                $data['classe'],
                $data['inscription'],
            ]))
            ->assertOk()
            ->assertSee('bulletin-student-photo')
            ->assertSee('/storage/avatars/eleve-test.jpg', false);
    }

    public function test_bulletin_applies_the_subject_conversion_on_ten(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure(true);
        $evaluation = $this->creerEvaluation($data, 1, 'Devoir', 'Devoir sur 20', 20);
        $evaluation->update(['coefficient' => 5]);
        $this->enregistrerNote($evaluation, $data['inscription'], 15);

        $this->get(route('bulletins.show', [
            $data['annee'],
            $data['classe'],
            $data['inscription'],
        ]))
            ->assertOk()
            ->assertSee('7,50')
            ->assertSee('10,00')
            ->assertDontSee('/ 10,00')
            ->assertSee('75,00 %')
            ->assertSee('Conversion sur 10');
    }

    public function test_bulletin_does_not_expose_an_enrollment_from_another_class_or_year(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->creerStructure();
        $autreClasse = Classe::create([
            'niveau_id' => $data['niveau']->id,
            'option_id' => $data['option']->id,
            'nom' => '6e B',
            'statut' => true,
        ]);
        $autreAnnee = AnneeScolaire::create([
            'nom' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-06-30',
            'statut' => false,
        ]);

        $this->get(route('bulletins.show', [
            $data['annee'],
            $autreClasse,
            $data['inscription'],
        ]))->assertNotFound();

        $this->get(route('bulletins.show', [
            $autreAnnee,
            $data['classe'],
            $data['inscription'],
        ]))->assertNotFound();
    }

    /**
     * @return array{
     *     annee: AnneeScolaire,
     *     niveau: Niveau,
     *     classe: Classe,
     *     section: Section,
     *     option: Option,
     *     matiere: Matiere,
     *     inscription: Inscription
     * }
     */
    private function creerStructure(bool $conversionSurDix = false): array
    {
        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);

        foreach ([
            [1, 1, '2026-09-01', '2026-10-15'],
            [2, 1, '2026-10-16', '2026-12-20'],
            [3, 2, '2027-01-10', '2027-03-15'],
            [4, 2, '2027-03-16', '2027-06-30'],
        ] as [$numero, $semestre, $debut, $fin]) {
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
        $section = Section::create([
            'nom' => 'Section commerciale',
            'statut' => true,
        ]);
        $option = Option::create([
            'section_id' => $section->id,
            'nom' => 'Commerciale et gestion',
            'statut' => true,
        ]);
        $classe = Classe::create([
            'niveau_id' => $niveau->id,
            'option_id' => $option->id,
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
        $inscription = $this->creerInscription($annee, $classe, 'Nsimba', 'Aline');

        return compact(
            'annee',
            'niveau',
            'classe',
            'section',
            'option',
            'matiere',
            'inscription'
        );
    }

    private function creerInscription(
        AnneeScolaire $annee,
        Classe $classe,
        string $nom,
        string $prenom,
        string $statut = 'active'
    ): Inscription {
        $eleve = Eleve::create([
            'nom' => $nom,
            'prenom' => $prenom,
            'sexe' => 'F',
            'classe_id' => $classe->id,
            'statut' => true,
        ]);

        return Inscription::create([
            'eleve_id' => $eleve->id,
            'classe_id' => $classe->id,
            'annee_scolaire_id' => $annee->id,
            'date_inscription' => $annee->date_debut,
            'statut' => $statut,
        ]);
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

    private function enregistrerNote(
        Evaluation $evaluation,
        Inscription $inscription,
        float $note
    ): void {
        Note::create([
            'evaluation_id' => $evaluation->id,
            'inscription_id' => $inscription->id,
            'note' => $note,
        ]);
    }
}
