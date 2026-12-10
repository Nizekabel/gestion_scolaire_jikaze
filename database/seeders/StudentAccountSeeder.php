<?php

namespace Database\Seeders;

use App\Models\Eleve;
use App\Models\User;
use App\Services\StudentAccountService;
use App\UserRole;
use Illuminate\Database\Seeder;

class StudentAccountSeeder extends Seeder
{
    public function run(StudentAccountService $service): void
    {
        $service->ensureForAll();

        $demoAccounts = User::query()
            ->where('role', UserRole::Student->value)
            ->where('must_change_password', true)
            ->whereHas('eleve', fn ($eleves) => $eleves
                ->where('matricule', 'like', 'DEMO-NK-2026-%')
                ->orWhereIn('matricule', [
                    'JIK-2026-0001',
                    'JIK-2026-0002',
                    'JIK-2026-0003',
                    'JIK-2026-0004',
                    'JIK-2026-0005',
                    'JIK-2026-0006',
                    'JIK-2026-0007',
                ]))
            ->get();

        foreach ($demoAccounts as $account) {
            $account->update(['must_change_password' => false]);
        }

        User::query()
            ->where('role', UserRole::Student->value)
            ->whereNull('username')
            ->whereNotNull('eleve_id')
            ->with('eleve')
            ->chunkById(100, function ($accounts): void {
                foreach ($accounts as $account) {
                    if ($account->eleve instanceof Eleve) {
                        $account->update([
                            'username' => $account->eleve->matricule,
                        ]);
                    }
                }
            });
    }
}
