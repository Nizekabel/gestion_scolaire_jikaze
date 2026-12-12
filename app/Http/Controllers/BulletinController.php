<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Inscription;
use App\Services\CahierCotesService;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BulletinController extends Controller
{
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'annee_scolaire_id' => ['nullable', 'integer', 'exists:annee_scolaires,id'],
            'classe_id' => ['nullable', 'integer', 'exists:classes,id'],
        ]);

        $annees = AnneeScolaire::query()
            ->orderByDesc('date_debut')
            ->get();
        $classes = Classe::query()
            ->with(['niveau', 'option'])
            ->when($request->user()->hasRole(UserRole::Teacher), fn ($query) => $query
                ->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                    ->where('user_id', $request->user()->id)))
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        $anneeChoisie = isset($filtres['annee_scolaire_id'])
            ? $annees->firstWhere('id', (int) $filtres['annee_scolaire_id'])
            : ($annees->first(fn (AnneeScolaire $annee): bool => $annee->statut) ?? $annees->first());
        $classeChoisie = isset($filtres['classe_id'])
            ? $classes->firstWhere('id', (int) $filtres['classe_id'])
            : null;
        $inscriptions = collect();

        if ($anneeChoisie && $classeChoisie) {
            $inscriptions = Inscription::query()
                ->with('eleve')
                ->where('annee_scolaire_id', $anneeChoisie->id)
                ->where('classe_id', $classeChoisie->id)
                ->where('statut', 'active')
                ->orderBy('id')
                ->get();
        }

        return view('bulletins.index', compact(
            'annees',
            'classes',
            'anneeChoisie',
            'classeChoisie',
            'inscriptions'
        ));
    }

    public function show(
        AnneeScolaire $annee,
        Classe $classe,
        Inscription $inscription,
        CahierCotesService $service
    ): View {
        abort_unless(
            ! request()->user()->hasRole(UserRole::Teacher)
                || $classe->affectationsEnseignants()
                    ->where('user_id', request()->user()->id)
                    ->exists(),
            404
        );

        abort_unless(
            (int) $inscription->annee_scolaire_id === (int) $annee->id
                && (int) $inscription->classe_id === (int) $classe->id
                && $inscription->statut === 'active',
            404
        );

        $inscription->load('eleve.user');
        $classe->load(['niveau.matieres', 'option.matieres', 'option.section']);
        $matieres = collect();

        if ($classe->niveau) {
            $matieres = $matieres->merge($classe->niveau->matieres);
        }

        if ($classe->option) {
            $matieres = $matieres->merge($classe->option->matieres);
        }

        $matieres = $matieres
            ->when(
                request()->user()->hasRole(UserRole::Teacher),
                fn ($collection) => $collection->filter(
                    fn ($matiere): bool => request()->user()->estAffecteA(
                        $classe->id,
                        $matiere->id
                    )
                )
            )
            ->unique('id')
            ->sortBy('nom')
            ->values();
        $bulletins = $service->construireBulletins($annee, $classe, $matieres);
        $bulletin = $bulletins->first(
            fn (array $ligne): bool => (int) $ligne['inscription']->id === (int) $inscription->id
        );

        abort_if($bulletin === null, 404);

        $effectif = $bulletins->count();

        return view('bulletins.show', compact(
            'annee',
            'classe',
            'inscription',
            'bulletin',
            'effectif'
        ));
    }
}
