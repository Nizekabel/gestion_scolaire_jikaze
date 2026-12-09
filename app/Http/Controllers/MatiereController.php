<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatiereController extends Controller
{
    // Afficher la liste des matières
    public function index(Request $request)
    {
        $query = Matiere::query();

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

        $matieres = $query->orderBy('nom')->paginate(15)
            ->withQueryString();

        return view('matieres.index', compact('matieres'));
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
