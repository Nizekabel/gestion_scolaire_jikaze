<?php

namespace Tests\Feature;

use App\Models\Sauvegarde;
use App\Models\User;
use App\Services\SauvegardeBaseService;
use App\UserRole;
use Mockery;
use RuntimeException;

class BackupTest extends CahierCotesTestCase
{
    public function test_only_administrator_can_access_backups(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $accountant = User::factory()->create([
            'role' => UserRole::Accountant,
        ]);

        $this->actingAs($administrator)
            ->get(route('backups.index'))
            ->assertOk();

        $this->actingAs($accountant)
            ->get(route('backups.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_request_a_manual_backup(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $backup = $this->createBackup();

        $this->mock(SauvegardeBaseService::class)
            ->shouldReceive('creer')
            ->once()
            ->with('manuelle', Mockery::on(fn (User $user): bool => $user->is($administrator)))
            ->andReturn($backup);

        $this->actingAs($administrator)
            ->post(route('backups.store'))
            ->assertRedirect(route('backups.index'))
            ->assertSessionHas('success');
    }

    public function test_manual_backup_failure_is_reported_to_the_administrator(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->mock(SauvegardeBaseService::class)
            ->shouldReceive('creer')
            ->once()
            ->with('manuelle', Mockery::on(fn (User $user): bool => $user->is($administrator)))
            ->andThrow(new RuntimeException(
                'La sauvegarde MySQL a échoué : erreur de connexion.'
            ));

        $this->actingAs($administrator)
            ->post(route('backups.store'))
            ->assertRedirect(route('backups.index'))
            ->assertSessionHasErrors([
                'backup' => 'La sauvegarde MySQL a échoué : erreur de connexion.',
            ]);
    }

    public function test_restore_requires_explicit_confirmation(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $backup = $this->createBackup();

        $this->mock(SauvegardeBaseService::class)
            ->shouldNotReceive('restaurer');

        $this->actingAs($administrator)
            ->post(route('backups.restore', $backup))
            ->assertRedirect()
            ->assertSessionHasErrors('confirmation');
    }

    public function test_administrator_can_restore_after_confirmation(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $backup = $this->createBackup();

        $this->mock(SauvegardeBaseService::class)
            ->shouldReceive('restaurer')
            ->once()
            ->with(
                Mockery::on(fn (Sauvegarde $restoredBackup): bool => $restoredBackup->is($backup)),
                Mockery::on(fn (User $user): bool => $user->is($administrator))
            );

        $this->actingAs($administrator)
            ->post(route('backups.restore', $backup), [
                'confirmation' => '1',
            ])
            ->assertRedirect(route('backups.index'))
            ->assertSessionHas('success');
    }

    private function createBackup(): Sauvegarde
    {
        return Sauvegarde::create([
            'nom' => 'jikaze-test.sql',
            'chemin' => 'backups/jikaze-test.sql',
            'taille' => 1024,
            'type' => 'manuelle',
            'statut' => 'reussie',
            'started_at' => now()->subMinute(),
            'completed_at' => now(),
        ]);
    }
}
