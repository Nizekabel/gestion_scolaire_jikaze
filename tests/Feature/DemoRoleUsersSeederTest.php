<?php

namespace Tests\Feature;

use App\Models\AffectationEnseignant;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\User;
use App\UserRole;
use Database\Seeders\DemoRoleUsersSeeder;
use Illuminate\Support\Facades\Hash;

class DemoRoleUsersSeederTest extends CahierCotesTestCase
{
    public function test_demo_role_users_are_created_once_without_replacing_existing_accounts(): void
    {
        $level = Niveau::create([
            'nom' => '1ère secondaire',
            'ordre' => 1,
            'statut' => true,
        ]);
        $class = Classe::create([
            'niveau_id' => $level->id,
            'nom' => '1ère A',
            'statut' => true,
        ]);
        $subject = Matiere::create([
            'code' => 'DEMO-ROLE',
            'nom' => 'Matière démo',
            'conversion_sur_dix' => false,
            'statut' => true,
        ]);
        $level->matieres()->attach($subject);
        $existing = User::factory()->create([
            'username' => 'prefet.demo',
            'password' => 'custom-password',
            'role' => UserRole::Prefect,
        ]);

        $seeder = app(DemoRoleUsersSeeder::class);
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('users', 4);
        $this->assertTrue(Hash::check('custom-password', $existing->fresh()->password));
        $this->assertDatabaseHas('users', [
            'username' => 'secretaire.demo',
            'role' => UserRole::Secretary->value,
        ]);
        $this->assertDatabaseHas('users', [
            'username' => 'comptable.demo',
            'role' => UserRole::Accountant->value,
        ]);
        $this->assertDatabaseHas('users', [
            'username' => 'enseignant.demo',
            'role' => UserRole::Teacher->value,
        ]);
        $this->assertDatabaseHas('affectations_enseignants', [
            'user_id' => User::query()->where('username', 'enseignant.demo')->value('id'),
            'classe_id' => $class->id,
            'matiere_id' => $subject->id,
        ]);
        $this->assertSame(
            1,
            AffectationEnseignant::query()
                ->where('user_id', User::query()->where('username', 'enseignant.demo')->value('id'))
                ->count()
        );
    }
}
