<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnneeScolaireController extends Controller
{
    // Afficher toutes les années scolaires
    public function index()
    {
        $annees = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('annees_scolaires.index', compact('annees'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('annees_scolaires.create');
    }

    // Enregistrer une nouvelle année scolaire
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:annee_scolaires,nom'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
        ], [
            'nom.required' => 'Le nom de l’année scolaire est obligatoire.',
            'nom.unique' => 'Cette année scolaire existe déjà.',
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_fin.required' => 'La date de fin est obligatoire.',
            'date_fin.after' => 'La date de fin doit être postérieure à la date de début.',
        ]);

        $donnees['statut'] = false;

        AnneeScolaire::create($donnees);

        return redirect()
            ->route('annees_scolaires.index')
            ->with('success', 'Année scolaire enregistrée avec succès.');
    }

    // Afficher une année scolaire
    public function show(AnneeScolaire $annees_scolaire)
    {
        return view('annees_scolaires.show', [
            'annee' => $annees_scolaire
        ]);
    }

    // Afficher le formulaire de modification
    public function edit(AnneeScolaire $annees_scolaire)
    {
        return view('annees_scolaires.edit', [
            'annee' => $annees_scolaire
        ]);
    }

    // Modifier une année scolaire
    public function update(Request $request, AnneeScolaire $annees_scolaire)
    {
        $donnees = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                'unique:annee_scolaires,nom,' . $annees_scolaire->id,
            ],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
        ]);

        $annees_scolaire->update($donnees);

        return redirect()
            ->route('annees_scolaires.index')
            ->with('success', 'Année scolaire modifiée avec succès.');
    }

    // Activer une année scolaire
    public function activer(AnneeScolaire $annees_scolaire)
    {
        DB::transaction(function () use ($annees_scolaire) {

            // Désactiver toutes les années scolaires
            AnneeScolaire::query()->update(['statut' => false]);

            // Activer l'année scolaire sélectionnée
            $annees_scolaire->update(['statut' => true]);

        });

        return redirect()
            ->route('annees_scolaires.index')
            ->with('success', 'L’année scolaire a été activée avec succès.');
    }

    // Supprimer une année scolaire
    
    // Supprimer une année scolaire
    public function destroy(AnneeScolaire $annees_scolaire)
    {
        // Empêcher la suppression d'une année scolaire active
        if ($annees_scolaire->statut) {
            return redirect()
                ->route('annees_scolaires.index')
                ->with('error', 'Impossible de supprimer une année scolaire active.');
        }

        // Empêcher la suppression si des inscriptions existent
        if ($annees_scolaire->inscriptions()->exists()) {
            return redirect()
                ->route('annees_scolaires.index')
                ->with('error', 'Impossible de supprimer une année scolaire qui possède déjà des inscriptions.');
        }

        // Supprimer l'année scolaire
        $annees_scolaire->delete();

        return redirect()
            ->route('annees_scolaires.index')
            ->with('success', 'Année scolaire supprimée avec succès.');
    }

}
