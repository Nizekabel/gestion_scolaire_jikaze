<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffectationEnseignant;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\User;
use App\Services\JournalActiviteService;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'identite' => ['nullable', 'string', 'max:255'],
            'identifiant' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', Rule::enum(UserRole::class)],
        ]);

        $users = User::query()->with('eleve');

        if (filled($filters['identite'] ?? null)) {
            $search = trim($filters['identite']);

            $users->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (filled($filters['identifiant'] ?? null)) {
            $search = trim($filters['identifiant']);

            $users
                ->leftJoin('eleves', 'users.eleve_id', '=', 'eleves.id')
                ->select('users.*')
                ->where(function ($query) use ($search): void {
                    $query->where('username', 'like', "%{$search}%")
                        ->orWhere('eleves.matricule', 'like', "%{$search}%");
                });
        }

        if (filled($filters['role'] ?? null)) {
            $users->where('role', $filters['role']);
        }

        $users = $users
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => UserRole::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => UserRole::options(),
            'eleves' => Eleve::query()
                ->whereDoesntHave('user')
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
            'eleve_id' => [
                Rule::requiredIf($request->input('role') === UserRole::Student->value),
                'nullable',
                'integer',
                'exists:eleves,id',
                'unique:users,eleve_id',
            ],
        ]);

        $data['username'] = filled($data['username']) ? trim($data['username']) : null;
        $data['eleve_id'] = $data['role'] === UserRole::Student->value
            ? $data['eleve_id']
            : null;
        $data['must_change_password'] = $data['role'] === UserRole::Student->value;

        $user = User::create($data);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'création utilisateur',
            'Utilisateurs',
            'Création du compte utilisateur.',
            ['utilisateur_id' => $user->id, 'role' => $user->role->value]
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Le compte utilisateur a été créé avec succès.');
    }

    public function edit(User $user): View
    {
        $viewData = [
            'user' => $user,
            'roles' => UserRole::options(),
            'eleves' => Eleve::query()
                ->whereDoesntHave('user')
                ->orWhere('id', $user->eleve_id)
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get(),
        ];

        if ($user->role === UserRole::Teacher) {
            $viewData['classes'] = Classe::query()
                ->with(['niveau', 'option'])
                ->where('statut', true)
                ->orderBy('nom')
                ->get();
            $viewData['matieres'] = Matiere::query()
                ->where('statut', true)
                ->with(['niveaux:id', 'options:id'])
                ->orderBy('nom')
                ->get();
            $classes = $viewData['classes'];
            $matieres = $viewData['matieres'];
            $viewData['matieresParClasse'] = $classes
                ->mapWithKeys(fn (Classe $classe): array => [
                    $classe->id => $matieres
                        ->filter(fn (Matiere $matiere): bool => $this->matiereEstAffecteeAClasse($matiere, $classe))
                        ->pluck('id')
                        ->values()
                        ->all(),
                ]);
            $viewData['affectations'] = AffectationEnseignant::query()
                ->with(['classe.niveau', 'classe.option', 'matiere'])
                ->where('user_id', $user->id)
                ->orderBy('classe_id')
                ->orderBy('matiere_id')
                ->get();
        }

        return view('admin.users.edit', $viewData);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
            'eleve_id' => [
                Rule::requiredIf($request->input('role') === UserRole::Student->value),
                'nullable',
                'integer',
                'exists:eleves,id',
                Rule::unique('users', 'eleve_id')->ignore($user),
            ],
        ]);

        if (
            $user->is(auth()->user())
            && (
                $data['role'] !== $user->role->value
                || ! $request->boolean('is_active')
            )
        ) {
            return back()
                ->withErrors([
                    'role' => 'Vous ne pouvez pas retirer votre propre rôle administrateur ni désactiver votre compte.',
                ])
                ->withInput();
        }

        $data['username'] = filled($data['username']) ? trim($data['username']) : null;
        $data['eleve_id'] = $data['role'] === UserRole::Student->value
            ? $data['eleve_id']
            : null;
        $data['must_change_password'] = $data['role'] === UserRole::Student->value
            && (
                $user->role !== UserRole::Student
                || (int) $user->eleve_id !== (int) $data['eleve_id']
            );
        $user->update($data);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'modification utilisateur',
            'Utilisateurs',
            'Modification du compte utilisateur.',
            ['utilisateur_id' => $user->id, 'role' => $user->role->value]
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Le compte utilisateur a été modifié avec succès.');
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        if ($user->is(auth()->user()) && ! $request->boolean('is_active')) {
            return back()->withErrors([
                'is_active' => 'Vous ne pouvez pas désactiver votre propre compte.',
            ]);
        }

        $user->update($data);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'modification statut utilisateur',
            'Utilisateurs',
            $user->is_active ? 'Activation du compte utilisateur.' : 'Désactivation du compte utilisateur.',
            ['utilisateur_id' => $user->id, 'is_active' => $user->is_active]
        );

        return redirect()
            ->route('users.index')
            ->with('success', $user->is_active
                ? 'Le compte utilisateur a été activé.'
                : 'Le compte utilisateur a été désactivé.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => $data['password'],
            'must_change_password' => $user->role === UserRole::Student,
        ]);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'réinitialisation mot de passe',
            'Utilisateurs',
            'Réinitialisation du mot de passe utilisateur.',
            ['utilisateur_id' => $user->id]
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Le mot de passe utilisateur a été réinitialisé.');
    }

    public function storeAssignment(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === UserRole::Teacher, 422);

        $data = $request->validate([
            'classe_id' => ['required', 'integer', 'exists:classes,id'],
            'matiere_id' => ['required', 'integer', 'exists:matieres,id'],
        ]);

        $classe = Classe::query()->findOrFail($data['classe_id']);
        $matiere = Matiere::query()->findOrFail($data['matiere_id']);

        if (! $this->matiereEstAffecteeAClasse($matiere, $classe)) {
            return back()
                ->withErrors([
                    'matiere_id' => 'Cette matière n’est pas enseignée dans le niveau ou l’option de la classe sélectionnée.',
                ])
                ->withInput();
        }

        AffectationEnseignant::query()->firstOrCreate([
            'user_id' => $user->id,
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
        ]);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'création affectation enseignant',
            'Affectations enseignants',
            'Affectation d’une matière à une classe.',
            [
                'enseignant_id' => $user->id,
                'classe_id' => $classe->id,
                'matiere_id' => $matiere->id,
            ]
        );

        return redirect()
            ->route('users.edit', $user)
            ->with('success', 'L’affectation enseignant a été enregistrée.');
    }

    public function destroyAssignment(User $user, AffectationEnseignant $affectation): RedirectResponse
    {
        abort_unless($affectation->user_id === $user->id, 404);

        $affectation->delete();

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'suppression affectation enseignant',
            'Affectations enseignants',
            'Suppression d’une affectation enseignant.',
            ['enseignant_id' => $user->id, 'affectation_id' => $affectation->id]
        );

        return redirect()
            ->route('users.edit', $user)
            ->with('success', 'L’affectation enseignant a été supprimée.');
    }

    private function matiereEstAffecteeAClasse(Matiere $matiere, Classe $classe): bool
    {
        $matiereAuNiveau = $matiere->relationLoaded('niveaux')
            ? $matiere->niveaux->contains('id', $classe->niveau_id)
            : $matiere->niveaux()
                ->whereKey($classe->niveau_id)
                ->exists();

        $matiereDansOption = $classe->option_id !== null
            && ($matiere->relationLoaded('options')
                ? $matiere->options->contains('id', $classe->option_id)
                : $matiere->options()
                    ->whereKey($classe->option_id)
                    ->exists());

        return $matiereAuNiveau || $matiereDansOption;
    }
}
