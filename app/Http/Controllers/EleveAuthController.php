<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\JournalActiviteService;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EleveAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.eleve-connexion');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'matricule' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->with('eleve')
            ->where('role', UserRole::Student->value)
            ->where('is_active', true)
            ->whereHas('eleve', fn ($eleves) => $eleves
                ->where('matricule', trim($credentials['matricule'])))
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            app(JournalActiviteService::class)->enregistrer(
                null,
                'connexion élève échouée',
                'Authentification élève',
                'Tentative de connexion élève refusée.',
                ['matricule' => trim($credentials['matricule'])],
                $request
            );

            return back()
                ->withErrors(['matricule' => 'Le matricule ou le code personnel est incorrect.'])
                ->onlyInput('matricule');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        app(JournalActiviteService::class)->enregistrer(
            $user,
            'connexion élève',
            'Authentification élève',
            'Connexion élève réussie.',
            ['eleve_id' => $user->eleve_id],
            $request
        );

        return redirect()->route(
            $user->must_change_password
                ? 'eleve.password.edit'
                : 'eleve.dashboard'
        );
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        app(JournalActiviteService::class)->enregistrer(
            $user,
            'déconnexion élève',
            'Authentification élève',
            'Déconnexion élève effectuée.',
            ['eleve_id' => $user?->eleve_id],
            $request
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('eleve.login');
    }
}
