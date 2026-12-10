<?php

namespace Tests\Feature;

use App\Models\User;

class StatistiqueControllerTest extends CahierCotesTestCase
{
    public function test_statistics_page_shows_empty_chart_states_without_an_active_school_year(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('statistiques.index'))
            ->assertOk()
            ->assertSee('Graphiques de répartition')
            ->assertSee('Inscriptions par sexe')
            ->assertSee('Élèves par niveau')
            ->assertSee('Répartition par âge')
            ->assertSee('Imprimer les statistiques')
            ->assertSee('onclick="window.print()"', false)
            ->assertSee('Aucune donnée disponible pour cette période.')
            ->assertSee('table table-striped table-hover align-middle mb-0', false);
    }
}
