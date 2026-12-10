<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $identifiants = config('auth.initial_admin');

        User::query()->firstOrCreate(
            ['username' => $identifiants['username']],
            [
                'name' => 'Administrateur',
                'email' => $identifiants['email'],
                'password' => $identifiants['password'],
                'role' => UserRole::Administrator,
                'is_active' => true,
            ]
        );
    }
}
