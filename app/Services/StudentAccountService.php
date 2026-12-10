<?php

namespace App\Services;

use App\Models\Eleve;
use App\Models\User;
use App\UserRole;

class StudentAccountService
{
    public function ensureFor(Eleve $eleve): User
    {
        $account = User::query()
            ->where('eleve_id', $eleve->id)
            ->first();

        if ($account instanceof User) {
            if (blank($account->username)) {
                $account->update([
                    'username' => $eleve->matricule,
                ]);
            }

            return $account;
        }

        return User::create([
            'name' => trim(implode(' ', array_filter([
                $eleve->nom,
                $eleve->postnom,
                $eleve->prenom,
            ]))),
            'username' => $eleve->matricule,
            'email' => "eleve-{$eleve->id}@eleve.local",
            'password' => '1234',
            'role' => UserRole::Student,
            'is_active' => true,
            'eleve_id' => $eleve->id,
            'must_change_password' => true,
        ]);
    }

    public function ensureForAll(): int
    {
        $created = 0;

        Eleve::query()
            ->whereDoesntHave('user')
            ->chunkById(100, function ($eleves) use (&$created): void {
                foreach ($eleves as $eleve) {
                    $this->ensureFor($eleve);
                    $created++;
                }
            });

        return $created;
    }
}
