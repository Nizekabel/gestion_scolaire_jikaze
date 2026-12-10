<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\User;

class DashboardControllerTest extends CahierCotesTestCase
{
    public function test_dashboard_displays_school_indicators_and_module_links(): void
    {
        $this->actingAs(User::factory()->create());

        $annee = AnneeScolaire::create([
            'nom' => '2026-2027',
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-06-30',
            'statut' => true,
        ]);

        Eleve::create([
            'nom' => 'Nsimba',
            'prenom' => 'Aline',
            'sexe' => 'F',
            'classe_id' => Classe::create([
                'niveau_id' => Niveau::create([
                    'nom' => 'Sixième',
                    'ordre' => 1,
                    'statut' => true,
                ])->id,
                'nom' => '6e A',
                'statut' => true,
            ])->id,
            'statut' => true,
        ]);

        Matiere::create([
            'code' => 'MAT',
            'nom' => 'Mathématiques',
            'conversion_sur_dix' => false,
            'statut' => true,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('INSTITUT JIKAZE')
            ->assertSee('Année active :')
            ->assertSee($annee->nom)
            ->assertSee('Élèves actifs')
            ->assertSee('1')
            ->assertSee('Cahiers de côtes')
            ->assertSee(route('carnet_recus.index'))
            ->assertSee('/vendor/bootstrap/css/bootstrap.min.css')
            ->assertSee('/vendor/bootstrap/js/bootstrap.bundle.min.js')
            ->assertSee('/css/app-shell.css')
            ->assertSee('/js/theme.js')
            ->assertSee('data-theme-toggle')
            ->assertSee('Thème sombre')
            ->assertSee('data-bs-toggle="offcanvas"', false)
            ->assertSee(route('annees_scolaires.index'))
            ->assertDontSee('cdn.jsdelivr.net');
    }

    public function test_existing_module_pages_use_the_shared_navigation_layout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('matieres.index'))
            ->assertOk()
            ->assertSee('Gestion des matières')
            ->assertSee('id="appSidebar"', false)
            ->assertSee(route('dashboard'))
            ->assertSee(route('cahiers_cotes.index'))
            ->assertSee('/css/app-shell.css')
            ->assertSee('class="card border-0 shadow-sm mb-4"', false)
            ->assertSee('class="table table-striped table-hover align-middle mb-0"', false)
            ->assertDontSee('cdn.jsdelivr.net');
    }

    public function test_dashboard_handles_an_unconfigured_school_year(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Aucune année scolaire active')
            ->assertSee('activer une année');
    }
}
