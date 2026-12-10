<?php

namespace App\Services;

use App\Models\JournalActivite;
use App\Models\User;
use Illuminate\Http\Request;

class JournalActiviteService
{
    /**
     * @param  array<string, mixed>  $details
     */
    public function enregistrer(
        ?User $user,
        string $action,
        string $module,
        ?string $description = null,
        array $details = [],
        ?Request $request = null
    ): JournalActivite {
        $request ??= request();

        return JournalActivite::create([
            'user_id' => $user?->id,
            'role' => $user?->role?->value,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'details' => $this->filtrerDetails($details),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $details
     * @return array<string, mixed>
     */
    private function filtrerDetails(array $details): array
    {
        $clefsSensibles = [
            'password',
            'password_confirmation',
            'current_password',
            'secret',
            'token',
            'code',
            'code_personnel',
        ];

        foreach ($clefsSensibles as $clef) {
            unset($details[$clef]);
        }

        return $details;
    }
}
