<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SectionSeeder::class,
            OptionSeeder::class,
            NiveauSeeder::class,
            MatiereSeeder::class,
            DemoFraisScolairesSeeder::class,
            AdminUserSeeder::class,
            DemoRoleUsersSeeder::class,
            StudentAccountSeeder::class,
        ]);

        // User::factory(10)->create();

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );
    }
}
