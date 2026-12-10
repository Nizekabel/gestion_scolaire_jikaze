<?php

namespace Tests\Feature;

use App\Models\JournalActivite;
use App\Models\User;
use App\UserRole;
use Database\Seeders\AdminUserSeeder;

class ActivityLogTest extends CahierCotesTestCase
{
    public function test_login_is_logged_without_recording_the_password(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->post(route('connexion.store'), [
            'login' => 'admin',
            'password' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $entry = JournalActivite::query()
            ->where('action', 'connexion')
            ->latest('created_at')
            ->firstOrFail();

        $this->assertSame('Authentification', $entry->module);
        $this->assertSame(UserRole::Administrator->value, $entry->role);
        $this->assertArrayNotHasKey('password', $entry->details ?? []);
    }

    public function test_administrator_can_consult_activity_logs(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        JournalActivite::create([
            'user_id' => $administrator->id,
            'role' => UserRole::Administrator->value,
            'action' => 'test',
            'module' => 'Tests',
            'description' => 'Entrée de test.',
            'details' => [],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'created_at' => now(),
        ]);

        $this->actingAs($administrator)
            ->get(route('activity_logs.index'))
            ->assertOk()
            ->assertSee('Journal d’activité')
            ->assertSee('Entrée de test.');
    }

    public function test_non_administrator_cannot_consult_activity_logs(): void
    {
        $secretary = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);

        $this->actingAs($secretary)
            ->get(route('activity_logs.index'))
            ->assertForbidden();
    }
}
