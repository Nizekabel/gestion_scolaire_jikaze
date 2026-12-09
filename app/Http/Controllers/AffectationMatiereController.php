<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AffectationMatiereController extends Controller
{
    // Afficher le formulaire et les affectations existantes
    public function index()
    {
        $matieres = Matiere::where('statut', true)
            ->orderBy('nom')
            ->get();

        $niveaux = Niveau::where('statut', true)
            ->with('matieres')
            ->orderBy('ordre')
            ->get();

        $options = Option::where('statut', true)
            ->with(['section', 'matieres'])
            ->orderBy('nom')
            ->get();

        return view('affectations_matieres.index', compact(
            'matieres',
            'niveaux',
            'options'
        ));
    }

    // Enregistrer de nouvelles affectations
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'type_affectation' => [
                'required',
                'in:niveau,option',
            ],
            'matiere_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'matiere_ids.*' => [
                'required',
                'integer',
                'exists:matieres,id',
            ],
            'niveau_id' => [
                'required_if:type_affectation,niveau',
                'nullable',
                'exists:niveaux,id',
            ],
            'option_id' => [
                'required_if:type_affectation,option',
                'nullable',
                'exists:options,id',
            ],
        ]);

        DB::transaction(function () use ($donnees) {
            if ($donnees['type_affectation'] === 'niveau') {
                $niveau = Niveau::findOrFail($donnees['niveau_id']);

                $niveau->matieres()->syncWithoutDetaching(
                    $donnees['matiere_ids']
                );
            } else {
                $option = Option::findOrFail($donnees['option_id']);

                $option->matieres()->syncWithoutDetaching(
                    $donnees['matiere_ids']
                );
            }
        });

        return redirect()
            ->route('affectations_matieres.index')
            ->with('success', 'Les matières ont été affectées avec succès.');
    }

    // Supprimer une affectation sans supprimer la matière
    public function destroy($type, $parent, $matiere)
    {
        abort_unless(in_array($type, ['niveau', 'option']), 404);

        $matiereExistante = Matiere::findOrFail($matiere);

        if ($type === 'niveau') {
            $element = Niveau::findOrFail($parent);
            $element->matieres()->detach($matiereExistante->id);
        } else {
            $element = Option::findOrFail($parent);
            $element->matieres()->detach($matiereExistante->id);
        }

        return redirect()
            ->route('affectations_matieres.index')
            ->with('success', 'L’affectation a été supprimée avec succès.');
    }
}
