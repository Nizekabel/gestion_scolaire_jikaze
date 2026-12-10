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
use Database\Seeders\DemoPeriodesEvaluationsNotesSeeder;
use RuntimeException;

class DemoPeriodesEvaluationsNotesSeederTest extends CahierCotesTestCase
{
    public function test_it_updates_official_periods_and_adds_demo_assessments_and_marks_idempotently(): void
    {
        $this->actingAs(User::factory()->create());

        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-07-02',
            'statut' => true,
        ]);
        $niveau = Niveau::create([
            'nom' => '7ème EB',
            'ordre' => 1,
            'statut' => true,
        ]);
        $classe = Classe::create([
            'niveau_id' => $niveau->id,
            'nom' => '7ème EB A',
            'statut' => true,
        ]);
        $niveauSansMatiere = Niveau::create([
            'nom' => '8ème EB',
            'ordre' => 2,
            'statut' => true,
        ]);
        $classeSansMatiere = Classe::create([
            'niveau_id' => $niveauSansMatiere->id,
            'nom' => '8ème EB A',
            'statut' => true,
        ]);
        $matiere = Matiere::create([
            'code' => 'MAT',
            'nom' => 'Mathématiques',
            'conversion_sur_dix' => true,
            'statut' => true,
        ]);
        $matiere->niveaux()->attach($niveau);

        $periodeInitiale = [];
        foreach ([
            [1, 1, '2026-12-01', '2026-12-31'],
            [2, 1, '2026-12-09', '2027-01-10'],
            [3, 2, '2027-02-28', '2027-03-07'],
        ] as [$numero, $semestre, $debut, $fin]) {
            $periodeInitiale[$numero] = PeriodeScolaire::create([
                'annee_scolaire_id' => $annee->id,
                'numero' => $numero,
                'semestre' => $semestre,
                'nom' => "Période {$numero}",
                'date_debut' => $debut,
                'date_fin' => $fin,
                'statut' => true,
            ]);
        }

        $inscriptionDemo = $this->creerInscription(
            $annee,
            $classe,
            'DEMO-NK-2026-0001'
        );
        $inscriptionOrdinaire = $this->creerInscription(
            $annee,
            $classe,
            'JIK-2026-0001'
        );
        $inscriptionSansMatiere = $this->creerInscription(
            $annee,
            $classeSansMatiere,
            'DEMO-NK-2026-0002'
        );

        $evaluationNonNotee = Evaluation::create([
            'periode_scolaire_id' => $periodeInitiale[1]->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
            'titre' => 'Calcul',
            'type' => 'Devoir',
            'date_evaluation' => '2026-12-09',
            'bareme' => 20,
            'coefficient' => 1,
            'statut' => true,
        ]);
        $evaluationNotee = Evaluation::create([
            'periode_scolaire_id' => $periodeInitiale[3]->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
            'titre' => 'Évaluation existante',
            'type' => 'Interrogation',
            'date_evaluation' => '2027-02-28',
            'bareme' => 20,
            'coefficient' => 1,
            'statut' => true,
        ]);
        $noteExistante = Note::create([
            'evaluation_id' => $evaluationNotee->id,
            'inscription_id' => $inscriptionOrdinaire->id,
            'note' => 14,
        ]);

        $seeder = app(DemoPeriodesEvaluationsNotesSeeder::class);
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('periode_scolaires', 4);
        $periodes = PeriodeScolaire::query()
            ->where('annee_scolaire_id', $annee->id)
            ->get()
            ->keyBy('numero');
        $this->assertSame('1ère période', $periodes[1]->nom);
        $this->assertSame('2026-09-01', $periodes[1]->date_debut->toDateString());
        $this->assertSame('2026-11-04', $periodes[1]->date_fin->toDateString());
        $this->assertSame(1, (int) $periodes[1]->semestre);
        $this->assertSame('2026-11-09', $periodes[2]->date_debut->toDateString());
        $this->assertSame('2027-02-17', $periodes[2]->date_fin->toDateString());
        $this->assertSame(1, (int) $periodes[2]->semestre);
        $this->assertSame('2027-02-22', $periodes[3]->date_debut->toDateString());
        $this->assertSame('2027-04-24', $periodes[3]->date_fin->toDateString());
        $this->assertSame(2, (int) $periodes[3]->semestre);
        $this->assertSame('2027-04-26', $periodes[4]->date_debut->toDateString());
        $this->assertSame('2027-07-02', $periodes[4]->date_fin->toDateString());
        $this->assertSame(2, (int) $periodes[4]->semestre);
        $this->assertSame(
            $periodeInitiale[2]->id,
            $evaluationNonNotee->fresh()->periode_scolaire_id
        );
        $this->assertSame('14.00', (string) $noteExistante->fresh()->note);

        $evaluationsDemo = Evaluation::query()
            ->where('titre', 'like', '[DEMO]%')
            ->get();

        $this->assertCount(6, $evaluationsDemo);
        $this->assertSame(
            6,
            Note::query()
                ->whereIn('evaluation_id', $evaluationsDemo->modelKeys())
                ->where('inscription_id', $inscriptionDemo->id)
                ->count()
        );
        $this->assertSame(
            6,
            Note::query()
                ->whereIn('evaluation_id', $evaluationsDemo->modelKeys())
                ->where('inscription_id', $inscriptionOrdinaire->id)
                ->count()
        );
        $this->assertSame(
            0,
            Evaluation::query()
                ->where('classe_id', $inscriptionSansMatiere->classe_id)
                ->where('titre', 'like', '[DEMO]%')
                ->count()
        );
        $this->assertSame(13, Note::query()->count());

        $examens = $evaluationsDemo->where('type', 'Examen')->sortBy('date_evaluation');
        $this->assertCount(2, $examens);
        $this->assertSame(
            ['2027-02-09', '2027-05-24'],
            $examens->map(
                fn (Evaluation $evaluation): string => $evaluation->date_evaluation->toDateString()
            )->values()->all()
        );

        foreach ($evaluationsDemo as $evaluation) {
            $periode = PeriodeScolaire::query()
                ->where('annee_scolaire_id', $annee->id)
                ->where('id', $evaluation->periode_scolaire_id)
                ->firstOrFail();

            $this->assertGreaterThanOrEqual(
                $periode->date_debut->toDateString(),
                $evaluation->date_evaluation->toDateString()
            );
            $this->assertLessThanOrEqual(
                $periode->date_fin->toDateString(),
                $evaluation->date_evaluation->toDateString()
            );
        }

        $notesDemo = Note::query()
            ->whereIn('evaluation_id', $evaluationsDemo->modelKeys())
            ->get();

        foreach ($notesDemo as $note) {
            $this->assertGreaterThanOrEqual(8, (float) $note->note);
            $this->assertLessThanOrEqual(20, (float) $note->note);
            $this->assertSame('Note fictive de démonstration', $note->observation);
        }

        $this->get(route('cahiers_cotes.show', [$annee, $classe, $matiere]))
            ->assertOk()
            ->assertSee('[DEMO] Interrogation - Période I')
            ->assertSee('[DEMO] Examen du premier semestre')
            ->assertSee('10.00')
            ->assertSee('Provisoire');
    }

    public function test_it_refuses_to_apply_the_2026_calendar_to_another_active_year(): void
    {
        AnneeScolaire::create([
            'nom' => '2027-2028',
            'date_debut' => '2027-09-01',
            'date_fin' => '2028-07-01',
            'statut' => true,
        ]);

        $this->expectException(RuntimeException::class);

        app(DemoPeriodesEvaluationsNotesSeeder::class)->run();
    }

    private function creerInscription(
        AnneeScolaire $annee,
        Classe $classe,
        string $matricule
    ): Inscription {
        $eleve = new Eleve([
            'nom' => 'KAMBALE',
            'prenom' => 'Jean',
            'sexe' => 'M',
            'classe_id' => $classe->id,
            'statut' => true,
        ]);
        $eleve->matricule = $matricule;
        $eleve->save();

        return Inscription::create([
            'eleve_id' => $eleve->id,
            'classe_id' => $classe->id,
            'annee_scolaire_id' => $annee->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);
    }
}
