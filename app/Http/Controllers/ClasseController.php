<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Niveau;
use App\Models\Option;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClasseController extends Controller
{
    /**
     * Afficher la liste des classes.
     */
    public function index(Request $request)
    {
        $query = Classe::with(['niveau', 'option'])
            ->withCount('inscriptions');

        if ($request->user()->hasRole(UserRole::Teacher)) {
            $query->whereHas('affectationsEnseignants', fn ($affectations) => $affectations
                ->where('user_id', $request->user()->id));
        }

        // Recherche par nom de classe.
        if ($request->filled('recherche')) {
            $query->where('nom', 'like', '%'.$request->recherche.'%');
        }

        // Filtrer par statut.
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrer par niveau.
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }

        $classes = $query->orderBy('niveau_id')
            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        $niveaux = Niveau::orderBy('ordre')->get();

        return view('classes.index', compact('classes', 'niveaux'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $niveaux = Niveau::where('statut', true)
            ->orderBy('ordre')
            ->get();

        $options = Option::where('statut', true)
            ->orderBy('nom')
            ->get();

        return view('classes.create', compact('niveaux', 'options'));
    }

    /**
     * Enregistrer une nouvelle classe.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'niveau_id' => ['required', 'exists:niveaux,id'],
            'option_id' => ['nullable', 'exists:options,id'],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $validator->after(function ($validator) use ($request) {
            $doublon = Classe::where('niveau_id', $request->niveau_id)
                ->where('nom', $request->nom);

            if ($request->filled('option_id')) {
                $doublon->where('option_id', $request->option_id);
            } else {
                $doublon->whereNull('option_id');
            }

            if ($doublon->exists()) {
                $validator->errors()->add(
                    'nom',
                    'Une classe portant ce nom existe déjà pour ce niveau et cette option.'
                );
            }
        });

        $validated = $validator->validate();

        $validated['statut'] = true;

        Classe::create($validated);

        return redirect()
            ->route('classes.index')
            ->with('success', 'La classe a été créée avec succès.');
    }

    /**
     * Afficher les détails d'une classe.
     */
    public function show(Classe $classe)
    {
        abort_unless(
            ! request()->user()->hasRole(UserRole::Teacher)
                || $classe->affectationsEnseignants()
                    ->where('user_id', request()->user()->id)
                    ->exists(),
            404
        );

        $classe->load(['niveau', 'option', 'inscriptions.eleve']);

        return view('classes.show', compact('classe'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Classe $classe)
    {
        $niveaux = Niveau::orderBy('ordre')->get();

        $options = Option::orderBy('nom')->get();

        return view('classes.edit', compact('classe', 'niveaux', 'options'));
    }

    /**
     * Mettre à jour une classe.
     */
    public function update(Request $request, Classe $classe)
    {
        $validator = Validator::make($request->all(), [
            'niveau_id' => ['required', 'exists:niveaux,id'],
            'option_id' => ['nullable', 'exists:options,id'],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $validator->after(function ($validator) use ($request, $classe) {
            $doublon = Classe::where('niveau_id', $request->niveau_id)
                ->where('nom', $request->nom)
                ->where('id', '!=', $classe->id);

            if ($request->filled('option_id')) {
                $doublon->where('option_id', $request->option_id);
            } else {
                $doublon->whereNull('option_id');
            }

            if ($doublon->exists()) {
                $validator->errors()->add(
                    'nom',
                    'Une autre classe portant ce nom existe déjà pour ce niveau et cette option.'
                );
            }
        });

        $validated = $validator->validate();

        $classe->update($validated);

        return redirect()
            ->route('classes.index')
            ->with('success', 'La classe a été modifiée avec succès.');
    }

    /**
     * Désactiver une classe sans la supprimer.
     */
    public function destroy(Classe $classe)
    {
        $classe->update(['statut' => false]);

        return redirect()
            ->route('classes.index')
            ->with('success', 'La classe a été désactivée avec succès.');
    }

    /**
     * Réactiver une classe.
     */
    public function activer(Classe $classe)
    {
        $classe->update(['statut' => true]);

        return redirect()
            ->route('classes.index')
            ->with('success', 'La classe a été réactivée avec succès.');
    }
}
