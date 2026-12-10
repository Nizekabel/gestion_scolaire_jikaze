<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Hash;

class PublicAuthenticationTest extends CahierCotesTestCase
{
    public function test_public_homepage_shows_institutional_information_without_private_data(): void
    {
        $this->get(route('accueil'))
            ->assertOk()
            ->assertSee('INSTITUT JIKAZE')
            ->assertSee('Kiwanja, quartier Buturande')
            ->assertSee('Abbé HANYURWABAKE')
            ->assertSee('1974')
            ->assertSee('1980')
            ->assertSee('Commerciales et Gestion')
            ->assertSee('Pédagogie normale')
            ->assertSee('Nutrition')
            ->assertSee('Préfet des études')
            ->assertSee('Caissier / Intendant')
            ->assertSee('Titulaires de classe et enseignants')
            ->assertSee('Vision et mission')
            ->assertSee('Accéder à l’administration')
            ->assertSee('/vendor/bootstrap/css/bootstrap.min.css')
            ->assertSee('/vendor/bootstrap/js/bootstrap.bundle.min.js')
            ->assertSee('institutCarousel')
            ->assertSee('institut-jikaze-campus-1.jpg')
            ->assertSee('institut-jikaze-campus-2.jpg')
            ->assertSee('institut-jikaze-campus-3.jpg')
            ->assertDontSee('cdn.jsdelivr.net')
            ->assertDontSee('Élèves actifs')
            ->assertDontSee('Paiements des frais scolaires');
    }

    public function test_guest_is_redirected_from_dashboard_and_administration_modules(): void
    {
        foreach ([
            route('dashboard'),
            route('eleves.index'),
            route('matieres.index'),
            route('cahiers_cotes.index'),
            route('etats_financiers.index'),
        ] as $url) {
            $this->get($url)->assertRedirect(route('connexion'));
        }
    }

    public function test_initial_admin_can_sign_in_and_sign_out_with_a_hashed_password(): void
    {
        $this->seed(AdminUserSeeder::class);
        $admin = User::query()->where('username', 'admin')->firstOrFail();

        $this->assertTrue(Hash::check('admin', $admin->password));
        $this->assertNotSame('admin', $admin->password);

        $this->get(route('eleves.index'))
            ->assertRedirect(route('connexion'));

        $this->post(route('connexion.store'), [
            'login' => 'admin',
            'password' => 'admin',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Déconnexion')
            ->assertSee('/vendor/bootstrap/css/bootstrap.min.css')
            ->assertSee('/vendor/bootstrap/js/bootstrap.bundle.min.js')
            ->assertDontSee('cdn.jsdelivr.net');

        $this->post(route('deconnexion'))
            ->assertRedirect(route('accueil'));
        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('connexion'));
    }

    public function test_admin_seeder_does_not_duplicate_the_account_or_reset_its_password(): void
    {
        $this->seed(AdminUserSeeder::class);
        $admin = User::query()->where('username', 'admin')->firstOrFail();
        $admin->update(['password' => 'new-secure-password']);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('new-secure-password', $admin->fresh()->password));
    }

    public function test_login_attempts_are_limited_after_six_failures(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->from(route('connexion'))->post(route('connexion.store'), [
                'login' => 'admin',
                'password' => 'incorrect',
            ]);
        }

        $this->from(route('connexion'))
            ->post(route('connexion.store'), [
                'login' => 'admin',
                'password' => 'incorrect',
            ])
            ->assertStatus(429);
    }
}
