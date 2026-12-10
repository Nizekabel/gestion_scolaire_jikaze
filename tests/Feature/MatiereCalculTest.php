<?php

namespace Tests\Feature;

use App\Models\Matiere;
use App\Models\User;

class MatiereCalculTest extends CahierCotesTestCase
{
    public function test_matiere_can_save_the_optional_conversion_setting(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('matieres.store'), [
            'code' => 'SCI',
            'nom' => 'Sciences',
            'conversion_sur_dix' => '1',
        ]);

        $matiere = Matiere::query()->where('code', 'SCI')->firstOrFail();

        $response->assertRedirect(route('matieres.index'));
        $this->assertTrue($matiere->conversion_sur_dix);
    }
}
