<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\AdminSystemNotification;
use App\Services\JournalActiviteService;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.connexion');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $user = User::query()
            ->where($loginField, $credentials['login'])
            ->where('is_active', true)
            ->where('role', '!=', UserRole::Student->value)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            app(JournalActiviteService::class)->enregistrer(
                null,
                'connexion échouée',
                'Authentification',
                'Tentative de connexion refusée.',
                ['login' => $credentials['login']],
                $request
            );

            return back()
                ->withErrors(['login' => 'Les identifiants fournis sont incorrects.'])
                ->onlyInput('login');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        app(JournalActiviteService::class)->enregistrer(
            $user,
            'connexion',
            'Authentification',
            'Connexion réussie.',
            [],
            $request
        );

        if ($user->role !== UserRole::Administrator) {
            Notification::send(
                User::query()
                    ->where('role', UserRole::Administrator->value)
                    ->where('is_active', true)
                    ->get(),
                new AdminSystemNotification(
                    'Nouvelle connexion',
                    "{$user->name} ({$user->role->label()}) vient de se connecter.",
                    'info',
                    route('activity_logs.index')
                )
            );
        }

        return redirect()->route(match ($user->role) {
            UserRole::Accountant => 'finance.dashboard',
            UserRole::Teacher => 'teacher.dashboard',
            UserRole::Secretary => 'secretary.dashboard',
            UserRole::Prefect => 'prefect.dashboard',
            default => 'dashboard',
        });
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user instanceof User, 401);
        $isStudent = $user?->role === UserRole::Student;

        app(JournalActiviteService::class)->enregistrer(
            $user,
            'déconnexion',
            'Authentification',
            'Déconnexion effectuée.',
            [],
            $request
        );

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(
            $isStudent ? 'eleve.login' : 'accueil'
        );
    }
}
