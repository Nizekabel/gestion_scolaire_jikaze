<?php

namespace App\Http\Controllers;

use App\Models\TypeFraisScolaire;
use Illuminate\Http\Request;

class TypeFraisScolaireController extends Controller
{
    // Afficher la liste des types de frais
    public function index()
    {
        $typesFrais = TypeFraisScolaire::orderBy('nom')->paginate(10);

        return view('types_frais_scolaires.index', compact('typesFrais'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('types_frais_scolaires.create');
    }

    // Enregistrer un nouveau type de frais
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:type_frais_scolaires,nom'],
            'description' => ['nullable', 'string'],
            'statut' => ['required', 'boolean'],
        ]);

        TypeFraisScolaire::create($donnees);

        return redirect()
            ->route('types_frais_scolaires.index')
            ->with('success', 'Type de frais ajouté avec succès.');
    }

    // Afficher les détails d'un type de frais
    public function show(TypeFraisScolaire $types_frais_scolaire)
    {
        return view('types_frais_scolaires.show', [
            'typeFrais' => $types_frais_scolaire
        ]);
    }

    // Afficher le formulaire de modification
    public function edit(TypeFraisScolaire $types_frais_scolaire)
    {
        return view('types_frais_scolaires.edit', [
            'typeFrais' => $types_frais_scolaire
        ]);
    }

    // Mettre à jour un type de frais
    public function update(Request $request, TypeFraisScolaire $types_frais_scolaire)
    {
        $donnees = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                'unique:type_frais_scolaires,nom,' . $types_frais_scolaire->id
            ],
            'description' => ['nullable', 'string'],
            'statut' => ['required', 'boolean'],
        ]);

        $types_frais_scolaire->update($donnees);

        return redirect()
            ->route('types_frais_scolaires.index')
            ->with('success', 'Type de frais modifié avec succès.');
    }

    // Supprimer un type de frais
    public function destroy(TypeFraisScolaire $types_frais_scolaire)
    {
        // Vérifier si ce type de frais est déjà utilisé dans un tarif
        if ($types_frais_scolaire->tarifs()->exists()) {
            return redirect()
                ->route('types_frais_scolaires.index')
                ->with('error', 'Impossible de supprimer ce type de frais, car il est déjà utilisé dans un ou plusieurs tarifs scolaires.');
        }

        $types_frais_scolaire->delete();

        return redirect()
            ->route('types_frais_scolaires.index')
            ->with('success', 'Type de frais supprimé avec succès.');
    }
}
