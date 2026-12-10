<?php

namespace Tests\Feature;

use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Option;
use App\Models\Section;
use App\Models\User;

class MatiereControllerTest extends CahierCotesTestCase
{
    public function test_index_filters_subjects_by_option(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerMatieresPourFiltres();

        $this->get(route('matieres.index', [
            'option_id' => $donnees['option']->id,
        ]))
            ->assertOk()
            ->assertSee('Matière liée uniquement à une option')
            ->assertDontSee('Matière liée uniquement à un niveau')
            ->assertDontSee('Matière sans affectation');
    }

    public function test_index_filters_subjects_by_level(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerMatieresPourFiltres();

        $this->get(route('matieres.index', [
            'niveau_id' => $donnees['niveau']->id,
        ]))
            ->assertOk()
            ->assertSee('Matière liée uniquement à un niveau')
            ->assertDontSee('Matière liée uniquement à une option')
            ->assertDontSee('Matière sans affectation');
    }

    public function test_index_includes_option_or_level_subjects_when_both_filters_are_selected(): void
    {
        $this->actingAs(User::factory()->create());
        $donnees = $this->creerMatieresPourFiltres();

        $this->get(route('matieres.index', [
            'option_id' => $donnees['option']->id,
            'niveau_id' => $donnees['niveau']->id,
        ]))
            ->assertOk()
            ->assertSee('Matière liée uniquement à une option')
            ->assertSee('Matière liée uniquement à un niveau')
            ->assertDontSee('Matière sans affectation')
            ->assertSee('Toutes les options')
            ->assertSee('Tous les niveaux')
            ->assertSee('Sciences')
            ->assertSee('4ème secondaire')
            ->assertSee('value="'.$donnees['option']->id.'" selected', false)
            ->assertSee('value="'.$donnees['niveau']->id.'" selected', false);
    }

    public function test_index_rejects_unknown_option_and_level_filters(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('matieres.index', [
            'option_id' => 'invalide',
            'niveau_id' => 999,
        ]))
            ->assertSessionHasErrors(['option_id', 'niveau_id']);
    }

    /**
     * @return array{option: Option, niveau: Niveau}
     */
    private function creerMatieresPourFiltres(): array
    {
        $section = Section::create([
            'nom' => 'Scientifique',
            'statut' => true,
        ]);
        $option = Option::create([
            'section_id' => $section->id,
            'nom' => 'Sciences',
            'statut' => true,
        ]);
        $niveau = Niveau::create([
            'nom' => '4ème secondaire',
            'ordre' => 4,
            'statut' => true,
        ]);

        $matiereOption = $this->creerMatiere('OPT', 'Matière liée uniquement à une option');
        $matiereNiveau = $this->creerMatiere('NIV', 'Matière liée uniquement à un niveau');
        $this->creerMatiere('LIB', 'Matière sans affectation');

        $option->matieres()->attach($matiereOption);
        $niveau->matieres()->attach($matiereNiveau);

        return compact('option', 'niveau');
    }

    private function creerMatiere(string $code, string $nom): Matiere
    {
        return Matiere::create([
            'code' => $code,
            'nom' => $nom,
            'conversion_sur_dix' => false,
            'statut' => true,
        ]);
    }
}
