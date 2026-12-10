<?php

namespace Database\Seeders;

use App\Models\AffectationEnseignant;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoRoleUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'username' => 'prefet.demo',
                'name' => 'Préfet de démonstration',
                'email' => 'prefet.demo@jikaze.local',
                'password' => '1234',
                'role' => UserRole::Prefect,
            ],
            [
                'username' => 'secretaire.demo',
                'name' => 'Secrétaire de démonstration',
                'email' => 'secretaire.demo@jikaze.local',
                'password' => '1234',
                'role' => UserRole::Secretary,
            ],
            [
                'username' => 'comptable.demo',
                'name' => 'Comptable de démonstration',
                'email' => 'comptable.demo@jikaze.local',
                'password' => '1234',
                'role' => UserRole::Accountant,
            ],
            [
                'username' => 'enseignant.demo',
                'name' => 'Enseignant de démonstration',
                'email' => 'enseignant.demo@jikaze.local',
                'password' => '1234',
                'role' => UserRole::Teacher,
            ],
        ];

        DB::transaction(function () use ($users): void {
            foreach ($users as $data) {
                User::query()->firstOrCreate(
                    ['username' => $data['username']],
                    [
                        ...$data,
                        'is_active' => true,
                        'must_change_password' => false,
                    ]
                );
            }

            $teacher = User::query()
                ->where('username', 'enseignant.demo')
                ->firstOrFail();
            $class = Classe::query()
                ->where('statut', true)
                ->orderBy('id')
                ->first();
            $subject = Matiere::query()
                ->where('statut', true)
                ->orderBy('id')
                ->first();

            if ($class instanceof Classe && $subject instanceof Matiere) {
                AffectationEnseignant::query()->firstOrCreate([
                    'user_id' => $teacher->id,
                    'classe_id' => $class->id,
                    'matiere_id' => $subject->id,
                ]);
            }
        });
    }
}
