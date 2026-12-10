<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Niveau;
use Database\Seeders\DemoElevesNordKivuSupplementairesSeeder;
use Illuminate\Database\Eloquent\Builder;

class DemoElevesNordKivuSupplementairesSeederTest extends CahierCotesTestCase
{
    public function test_it_adds_170_new_students_and_inscriptions_without_changing_existing_records(): void
    {
        $this->travelTo('2026-12-09 12:00:00');

        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);
        $classes = [];

        foreach ([
            ['niveau' => '7ème EB', 'ordre' => 1, 'classe' => '7ème EB A'],
            ['niveau' => '1ère secondaire', 'ordre' => 3, 'classe' => '1ère secondaire Sciences A'],
            ['niveau' => '4ème secondaire', 'ordre' => 6, 'classe' => '4ème secondaire Sciences A'],
        ] as $donneesClasse) {
            $niveau = Niveau::create([
                'nom' => $donneesClasse['niveau'],
                'ordre' => $donneesClasse['ordre'],
                'statut' => true,
            ]);
            $classes[] = Classe::create([
                'niveau_id' => $niveau->id,
                'nom' => $donneesClasse['classe'],
                'statut' => true,
            ]);
        }

        $eleveExistant = new Eleve([
            'nom' => 'Eleve',
            'prenom' => 'Existant',
            'sexe' => 'M',
            'classe_id' => $classes[0]->id,
            'statut' => true,
        ]);
        $eleveExistant->matricule = 'BASELINE-EXISTANT';
        $eleveExistant->save();
        $inscriptionExistante = Inscription::create([
            'eleve_id' => $eleveExistant->id,
            'classe_id' => $classes[0]->id,
            'annee_scolaire_id' => $annee->id,
            'date_inscription' => '2026-09-01',
            'statut' => 'active',
        ]);

        for ($numero = 9; $numero <= 208; $numero++) {
            $classe = $classes[($numero - 9) % count($classes)];
            $eleve = new Eleve([
                'nom' => 'Eleve demo existant',
                'prenom' => 'Temoin',
                'sexe' => 'M',
                'classe_id' => $classe->id,
                'statut' => true,
            ]);
            $eleve->matricule = 'DEMO-NK-2026-'.str_pad(
                (string) $numero,
                4,
                '0',
                STR_PAD_LEFT
            );
            $eleve->save();

            Inscription::create([
                'eleve_id' => $eleve->id,
                'classe_id' => $classe->id,
                'annee_scolaire_id' => $annee->id,
                'date_inscription' => '2026-09-01',
                'statut' => 'active',
            ]);
        }

        $eleveDemoExistant = Eleve::query()
            ->where('matricule', 'DEMO-NK-2026-0009')
            ->firstOrFail();
        $inscriptionDemoExistante = Inscription::query()
            ->where('eleve_id', $eleveDemoExistant->id)
            ->where('annee_scolaire_id', $annee->id)
            ->firstOrFail();

        $seeder = app(DemoElevesNordKivuSupplementairesSeeder::class);
        $seeder->run();
        $seeder->run();

        $this->assertSame(371, Eleve::query()->count());
        $this->assertSame(371, Inscription::query()->count());
        $this->assertSame(
            370,
            Eleve::query()->where('matricule', 'like', 'DEMO-NK-2026-%')->count()
        );
        $this->assertSame(
            170,
            Eleve::query()->whereBetween('matricule', [
                'DEMO-NK-2026-0209',
                'DEMO-NK-2026-0378',
            ])->count()
        );

        $repartition = Inscription::query()
            ->where('annee_scolaire_id', $annee->id)
            ->whereIn('classe_id', array_map(
                fn (Classe $classe): int => $classe->id,
                $classes
            ))
            ->whereHas('eleve', function (Builder $query): void {
                $query->whereBetween('matricule', [
                    'DEMO-NK-2026-0209',
                    'DEMO-NK-2026-0378',
                ]);
            })
            ->selectRaw('classe_id, COUNT(*) AS total')
            ->groupBy('classe_id')
            ->pluck('total')
            ->map(fn (int|string $total): int => (int) $total)
            ->sort()
            ->values()
            ->all();

        $this->assertSame([56, 57, 57], $repartition);
        $this->assertDatabaseHas('eleves', [
            'id' => $eleveExistant->id,
            'matricule' => 'BASELINE-EXISTANT',
            'nom' => 'Eleve',
            'prenom' => 'Existant',
            'classe_id' => $classes[0]->id,
        ]);
        $this->assertDatabaseHas('inscriptions', [
            'id' => $inscriptionExistante->id,
            'eleve_id' => $eleveExistant->id,
            'classe_id' => $classes[0]->id,
            'annee_scolaire_id' => $annee->id,
            'statut' => 'active',
        ]);
        $this->assertSame(
            '2026-09-01',
            $inscriptionExistante->fresh()->date_inscription->toDateString()
        );
        $this->assertDatabaseHas('eleves', [
            'id' => $eleveDemoExistant->id,
            'matricule' => 'DEMO-NK-2026-0009',
            'nom' => 'Eleve demo existant',
            'prenom' => 'Temoin',
        ]);
        $this->assertSame(
            '2026-09-01',
            $inscriptionDemoExistante->fresh()->date_inscription->toDateString()
        );

        $eleveAjoute = Eleve::query()
            ->where('matricule', 'DEMO-NK-2026-0209')
            ->firstOrFail();
        $inscriptionAjoutee = Inscription::query()
            ->where('eleve_id', $eleveAjoute->id)
            ->where('annee_scolaire_id', $annee->id)
            ->firstOrFail();

        $this->assertSame($classes[2]->id, $inscriptionAjoutee->classe_id);
        $this->assertSame('2026-12-09', $inscriptionAjoutee->date_inscription->toDateString());
        $this->assertSame('active', $inscriptionAjoutee->statut);
    }
}
