<?php

namespace Tests\Feature;

use App\Models\ParametreApplication;
use App\Models\User;
use App\UserRole;

class AdminSettingsTest extends CahierCotesTestCase
{
    public function test_administrator_can_update_application_settings(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->actingAs($administrator)
            ->put(route('settings.update'), [
                'nom_etablissement' => 'Institut JIKAZE Test',
                'adresse_etablissement' => 'Kiwanja',
                'telephone_etablissement' => '+243 999 000 000',
                'email_etablissement' => 'contact@example.test',
                'backup_retention_days' => 60,
            ])
            ->assertRedirect(route('settings.edit'));

        $this->assertDatabaseHas('parametres_application', [
            'cle' => 'nom_etablissement',
            'valeur' => 'Institut JIKAZE Test',
        ]);
        $this->assertSame(
            '60',
            ParametreApplication::valueFor('backup_retention_days')
        );
    }

    public function test_non_administrator_cannot_update_application_settings(): void
    {
        $secretary = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);

        $this->actingAs($secretary)
            ->get(route('settings.edit'))
            ->assertForbidden();
    }
}
