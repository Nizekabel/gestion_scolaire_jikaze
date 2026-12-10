<?php

namespace Tests\Feature;

use App\Models\JournalActivite;
use App\Models\Sauvegarde;
use App\Models\User;
use App\Notifications\AdminSystemNotification;
use App\UserRole;
use Illuminate\Support\Facades\Hash;

class AdminDashboardTest extends CahierCotesTestCase
{
    public function test_administrator_dashboard_displays_operational_summary(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
            'last_login_at' => now(),
        ]);
        User::factory()->create([
            'role' => UserRole::Teacher,
        ]);
        JournalActivite::create([
            'user_id' => $administrator->id,
            'role' => UserRole::Administrator->value,
            'action' => 'test opération',
            'module' => 'Tests',
            'description' => 'Opération de test.',
            'details' => [],
            'created_at' => now(),
        ]);
        Sauvegarde::create([
            'nom' => 'test.sql',
            'chemin' => 'backups/test.sql',
            'taille' => 100,
            'type' => 'manuelle',
            'statut' => 'reussie',
            'created_by' => $administrator->id,
            'started_at' => now()->subMinute(),
            'completed_at' => now(),
        ]);

        $this->actingAs($administrator)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total des élèves')
            ->assertSee('Enseignants')
            ->assertSee('Paiements enregistrés')
            ->assertSee('Recettes')
            ->assertSee('Dernières opérations')
            ->assertSee('Dernières connexions')
            ->assertSee('Dernière sauvegarde')
            ->assertSee('test opération');
    }

    public function test_administrator_can_update_profile_without_changing_role(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
            'password' => 'old-password',
        ]);

        $this->actingAs($administrator)
            ->put(route('profile.update'), [
                'name' => 'Nouvel administrateur',
                'username' => 'new-admin',
                'email' => 'new-admin@example.test',
            ])
            ->assertRedirect(route('profile.edit'));

        $administrator->refresh();

        $this->assertSame('Nouvel administrateur', $administrator->name);
        $this->assertSame('new-admin', $administrator->username);
        $this->assertSame(UserRole::Administrator, $administrator->role);
    }

    public function test_administrator_can_change_password(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
            'password' => 'old-password',
        ]);

        $this->actingAs($administrator)
            ->put(route('profile.password.update'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check(
            'new-password',
            $administrator->fresh()->password
        ));
    }

    public function test_notifications_are_personal_and_can_be_marked_as_read(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $otherAdministrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $administrator->notify(new AdminSystemNotification(
            'Test',
            'Notification personnelle.',
            'info',
            route('dashboard')
        ));

        $this->actingAs($administrator)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Notification personnelle.');

        $this->actingAs($otherAdministrator)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertDontSee('Notification personnelle.');

        $notification = $administrator->notifications()->firstOrFail();

        $this->actingAs($administrator)
            ->patch(route('notifications.read', $notification->id))
            ->assertRedirect(route('dashboard'));

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
