<?php

namespace App\Http\Controllers;

use App\Models\ChangementClasse;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Services\JournalActiviteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChangementClasseController extends Controller
{
    // Afficher le formulaire de changement de classe
    public function create(Inscription $inscription)
    {
        $inscription->load([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ]);

        if ($inscription->statut !== 'active') {
            abort(404);
        }

        $classes = Classe::with(['niveau', 'option'])
            ->where('statut', true)
            ->where('id', '!=', $inscription->classe_id)
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('changements_classes.create', compact(
            'inscription',
            'classes'
        ));
    }

    // Enregistrer le changement de classe
    public function store(Request $request, Inscription $inscription)
    {
        if ($inscription->statut !== 'active') {
            abort(404);
        }

        $donnees = $request->validate([
            'nouvelle_classe_id' => [
                'required',
                'exists:classes,id',
            ],
            'date_changement' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'motif' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $nouvelleClasse = Classe::where('id', $donnees['nouvelle_classe_id'])
            ->where('statut', true)
            ->first();

        if (! $nouvelleClasse) {
            throw ValidationException::withMessages([
                'nouvelle_classe_id' => 'La classe sélectionnée est inactive.',
            ]);
        }

        if ((int) $nouvelleClasse->id === (int) $inscription->classe_id) {
            throw ValidationException::withMessages([
                'nouvelle_classe_id' => 'L’élève est déjà inscrit dans cette classe.',
            ]);
        }

        DB::transaction(function () use ($inscription, $nouvelleClasse, $donnees) {

            // Enregistrer l'historique avant de modifier l'inscription.
            ChangementClasse::create([
                'eleve_id' => $inscription->eleve_id,
                'annee_scolaire_id' => $inscription->annee_scolaire_id,
                'ancienne_classe_id' => $inscription->classe_id,
                'nouvelle_classe_id' => $nouvelleClasse->id,
                'date_changement' => $donnees['date_changement'],
                'motif' => $donnees['motif'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // Mettre à jour la classe de l'inscription annuelle.
            $inscription->update([
                'classe_id' => $nouvelleClasse->id,
            ]);

            // Mettre également à jour la classe actuelle de l'élève.
            Eleve::where('id', $inscription->eleve_id)
                ->update([
                    'classe_id' => $nouvelleClasse->id,
                ]);
        });

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'changement de classe',
            'Changements de classe',
            'Changement de classe d’un élève.',
            [
                'inscription_id' => $inscription->id,
                'eleve_id' => $inscription->eleve_id,
                'ancienne_classe_id' => $inscription->getOriginal('classe_id'),
                'nouvelle_classe_id' => $nouvelleClasse->id,
            ]
        );

        return redirect()
            ->route('inscriptions.show', $inscription->id)
            ->with('success', 'Le changement de classe a été enregistré avec succès.');
    }
}
