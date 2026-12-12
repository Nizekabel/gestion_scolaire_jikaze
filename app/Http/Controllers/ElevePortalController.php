<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Note;
use App\Services\CahierCotesService;
use App\Services\JournalActiviteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ElevePortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $eleve = $this->eleveCourant($request);
        $inscription = $this->inscriptionActive($eleve->id);
        $classeCourante = $inscription?->classe ?? $eleve->classe()->with(['niveau', 'option'])->first();
        $bulletin = $inscription
            ? $this->construireBulletin($inscription, app(CahierCotesService::class))
            : null;
        $derniersResultats = $inscription
            ? Note::query()
                ->with(['evaluation.matiere', 'evaluation.periodeScolaire'])
                ->where('inscription_id', $inscription->id)
                ->latest('updated_at')
                ->limit(5)
                ->get()
            : collect();

        return view('eleve.dashboard', [
            'eleve' => $eleve,
            'inscription' => $inscription,
            'classeCourante' => $classeCourante,
            'bulletin' => $bulletin,
            'derniersResultats' => $derniersResultats,
            'notifications' => $request->user()
                ->unreadNotifications()
                ->latest()
                ->limit(5)
                ->get(),
            'hasActiveInscription' => $inscription !== null,
        ]);
    }

    public function notes(Request $request): View
    {
        $eleve = $this->eleveCourant($request);
        $inscription = $this->inscriptionActive($eleve->id);
        $notes = $inscription
            ? Note::query()
                ->with([
                    'evaluation.periodeScolaire',
                    'evaluation.matiere',
                ])
                ->where('inscription_id', $inscription->id)
                ->whereHas('evaluation.periodeScolaire', fn ($periodes) => $periodes
                    ->where('annee_scolaire_id', $inscription->annee_scolaire_id))
                ->orderByDesc('updated_at')
                ->get()
            : collect();

        return view('eleve.notes', compact('eleve', 'inscription', 'notes'));
    }

    public function bulletin(
        Request $request,
        CahierCotesService $service
    ): View {
        $eleve = $this->eleveCourant($request);
        $inscription = $this->inscriptionActive($eleve->id);

        abort_unless($inscription !== null, 404);

        return view('bulletins.show', $this->construireBulletin($inscription, $service));
    }

    public function profile(Request $request): View
    {
        $eleve = $this->eleveCourant($request);

        return view('eleve.profile', [
            'eleve' => $eleve,
            'inscription' => $this->inscriptionActive($eleve->id),
            'user' => $request->user(),
        ]);
    }

    public function notifications(Request $request): View
    {
        return view('eleve.notifications', [
            'notifications' => $request->user()
                ->notifications()
                ->latest()
                ->paginate(20),
        ]);
    }

    public function readNotification(Request $request, string $notification): RedirectResponse
    {
        $databaseNotification = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $databaseNotification->markAsRead();

        return redirect()->to(
            $databaseNotification->data['url'] ?? route('eleve.notifications')
        );
    }

    public function editPassword(Request $request): View
    {
        return view('eleve.password', [
            'eleve' => $this->eleveCourant($request),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Le code personnel actuel est incorrect.'])
                ->withInput();
        }

        $user->update([
            'password' => $data['password'],
            'must_change_password' => false,
        ]);

        app(JournalActiviteService::class)->enregistrer(
            $user,
            'modification code personnel',
            'Espace élève',
            'Modification du code personnel de l’élève.',
            ['eleve_id' => $user->eleve_id],
            $request
        );

        return redirect()
            ->route('eleve.dashboard')
            ->with('success', 'Votre code personnel a été modifié avec succès.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'avatar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:max_width=2000,max_height=2000',
                'max:2048',
            ],
        ]);

        $user = $request->user();
        $oldAvatarPath = $user->avatar_path;
        $avatarPath = $data['avatar']->store('avatars', 'public');

        $user->update(['avatar_path' => $avatarPath]);

        if ($oldAvatarPath && $oldAvatarPath !== $avatarPath) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()
            ->route('eleve.profile')
            ->with('success', 'Votre photo de profil a été mise à jour.');
    }

    private function eleveCourant(Request $request): Eleve
    {
        $eleve = $request->user()->eleve;

        abort_unless($eleve !== null, 403);

        return $eleve;
    }

    private function inscriptionActive(int $eleveId): ?Inscription
    {
        return Inscription::query()
            ->with(['anneeScolaire', 'classe.niveau', 'classe.option'])
            ->where('eleve_id', $eleveId)
            ->where('statut', 'active')
            ->whereHas('anneeScolaire', fn ($annees) => $annees->where('statut', true))
            ->latest('date_inscription')
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    private function construireBulletin(
        Inscription $inscription,
        CahierCotesService $service
    ): array {
        $annee = $inscription->anneeScolaire;
        $classe = $inscription->classe()
            ->with(['niveau.matieres', 'option.matieres', 'option.section'])
            ->firstOrFail();
        $matieres = collect();

        if ($classe->niveau) {
            $matieres = $matieres->merge($classe->niveau->matieres);
        }

        if ($classe->option) {
            $matieres = $matieres->merge($classe->option->matieres);
        }

        $matieres = $matieres->unique('id')->sortBy('nom')->values();
        $bulletins = $service->construireBulletins($annee, $classe, $matieres);
        $bulletin = $bulletins->first(
            fn (array $ligne): bool => (int) $ligne['inscription']->id === (int) $inscription->id
        );

        abort_if($bulletin === null, 404);

        return [
            'annee' => $annee,
            'classe' => $classe,
            'inscription' => $inscription,
            'bulletin' => $bulletin,
            'effectif' => $bulletins->count(),
        ];
    }
}
