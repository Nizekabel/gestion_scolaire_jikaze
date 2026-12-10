<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Option;
use App\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MatiereController extends Controller
{
    // Afficher la liste des matières
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'option_id' => ['nullable', 'integer', 'exists:options,id'],
            'niveau_id' => ['nullable', 'integer', 'exists:niveaux,id'],
        ]);

        $query = Matiere::query();

        if ($request->user()->hasRole(UserRole::Teacher)) {
            $query->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                ->where('user_id', $request->user()->id));
        }
        $optionId = $filtres['option_id'] ?? null;
        $niveauId = $filtres['niveau_id'] ?? null;

        // Recherche par code ou nom
        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->where(function ($q) use ($recherche) {
                $q->where('code', 'like', "%{$recherche}%")
                    ->orWhere('nom', 'like', "%{$recherche}%");
            });
        }

        // Filtrer par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($optionId !== null || $niveauId !== null) {
            $query->where(function (Builder $query) use ($optionId, $niveauId): void {
                if ($optionId !== null) {
                    $query->whereHas(
                        'options',
                        fn (Builder $optionsQuery) => $optionsQuery->whereKey($optionId)
                    );
                }

                if ($niveauId !== null) {
                    $niveauQuery = fn (Builder $niveauxQuery) => $niveauxQuery->whereKey($niveauId);

                    if ($optionId !== null) {
                        $query->orWhereHas('niveaux', $niveauQuery);
                    } else {
                        $query->whereHas('niveaux', $niveauQuery);
                    }
                }
            });
        }

        $matieres = $query->orderBy('nom')->paginate(15)
            ->withQueryString();

        $options = Option::query()->orderBy('nom')->get();
        $niveaux = Niveau::query()->orderBy('ordre')->get();

        return view('matieres.index', compact('matieres', 'options', 'niveaux'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('matieres.create');
    }

    // Enregistrer une nouvelle matière
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:matieres,code'],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'conversion_sur_dix' => ['required', 'boolean'],
        ]);

        $donnees['code'] = strtoupper(trim($donnees['code']));
        $donnees['nom'] = trim($donnees['nom']);
        $donnees['statut'] = true;

        Matiere::create($donnees);

        return redirect()
            ->route('matieres.index')
            ->with('success', 'La matière a été ajoutée avec succès.');
    }

    // Afficher les détails d'une matière
    public function show(Matiere $matiere)
    {
        abort_unless(
            ! request()->user()->hasRole(UserRole::Teacher)
                || $matiere->affectationsEnseignants()
                    ->where('user_id', request()->user()->id)
                    ->exists(),
            404
        );

        return view('matieres.show', compact('matiere'));
    }

    // Afficher le formulaire de modification
    public function edit(Matiere $matiere)
    {
        return view('matieres.edit', compact('matiere'));
    }

    // Modifier une matière
    public function update(Request $request, Matiere $matiere)
    {
        $donnees = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('matieres', 'code')->ignore($matiere->id),
            ],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'conversion_sur_dix' => ['required', 'boolean'],
        ]);

        $donnees['code'] = strtoupper(trim($donnees['code']));
        $donnees['nom'] = trim($donnees['nom']);

        $matiere->update($donnees);

        return redirect()
            ->route('matieres.index')
            ->with('success', 'La matière a été modifiée avec succès.');
    }

    // Désactiver une matière sans supprimer son historique
    public function destroy(Matiere $matiere)
    {
        $matiere->update([
            'statut' => false,
        ]);

        return redirect()
            ->route('matieres.index')
            ->with('success', 'La matière a été désactivée avec succès.');
    }
}
