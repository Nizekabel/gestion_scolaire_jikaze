<?php

namespace App\Http\Controllers;

use App\Models\TarifFraisScolaire;
use App\Models\TypeFraisScolaire;
use App\Models\Niveau;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TarifFraisScolaireController extends Controller
{
    // Afficher la liste des tarifs
    public function index()
    {
        $tarifs = TarifFraisScolaire::with([
            'typeFraisScolaire',
            'niveau',
            'anneeScolaire',
        ])
            ->latest()
            ->paginate(10);

        return view('tarifs_frais_scolaires.index', compact('tarifs'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $typesFrais = TypeFraisScolaire::where('statut', true)
            ->orderBy('nom')
            ->get();

        $niveaux = Niveau::where('statut', true)
            ->orderBy('ordre')
            ->get();

        $anneesScolaires = AnneeScolaire::orderBy('nom', 'desc')
            ->get();

        return view('tarifs_frais_scolaires.create', compact(
            'typesFrais',
            'niveaux',
            'anneesScolaires'
        ));
    }

    // Enregistrer un nouveau tarif
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'type_frais_scolaire_id' => [
                'required',
                'exists:type_frais_scolaires,id',
            ],
            'niveau_id' => [
                'required',
                'exists:niveaux,id',
            ],
            'annee_scolaire_id' => [
                'required',
                'exists:annee_scolaires,id',
            ],
            'montant' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'devise' => [
                'required',
                Rule::in(['CDF', 'USD']),
            ],
            'periodicite' => [
                'required',
                Rule::in(['annuelle', 'trimestrielle', 'mensuelle', 'unique']),
            ],
            'reference_officielle' => [
                'nullable',
                'string',
            ],
            'date_reference' => [
                'nullable',
                'date',
            ],
            'statut' => [
                'required',
                'boolean',
            ],
        ]);

        // Vérifier qu'un tarif identique n'existe pas déjà
        $existe = TarifFraisScolaire::where(
            'type_frais_scolaire_id',
            $donnees['type_frais_scolaire_id']
        )
            ->where('niveau_id', $donnees['niveau_id'])
            ->where('annee_scolaire_id', $donnees['annee_scolaire_id'])
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'niveau_id' =>
                        'Un tarif existe déjà pour ce type de frais, ce degré et cette année scolaire.',
                ]);
        }

        TarifFraisScolaire::create($donnees);

        return redirect()
            ->route('tarifs_frais_scolaires.index')
            ->with('success', 'Tarif scolaire enregistré avec succès.');
    }

    // Afficher les détails d'un tarif
    public function show(TarifFraisScolaire $tarifs_frais_scolaire)
    {
        $tarifs_frais_scolaire->load([
            'typeFraisScolaire',
            'niveau',
            'anneeScolaire',
        ]);

        return view('tarifs_frais_scolaires.show', [
            'tarif' => $tarifs_frais_scolaire,
        ]);
    }

    // Afficher le formulaire de modification
    public function edit(TarifFraisScolaire $tarifs_frais_scolaire)
    {
        $typesFrais = TypeFraisScolaire::where('statut', true)
            ->orderBy('nom')
            ->get();

        $niveaux = Niveau::where('statut', true)
            ->orderBy('ordre')
            ->get();

        $anneesScolaires = AnneeScolaire::orderBy('nom', 'desc')
            ->get();

        return view('tarifs_frais_scolaires.edit', compact(
            'tarifs_frais_scolaire',
            'typesFrais',
            'niveaux',
            'anneesScolaires'
        ));
    }

    // Modifier un tarif
    public function update(
        Request $request,
        TarifFraisScolaire $tarifs_frais_scolaire
    ) {
        $donnees = $request->validate([
            'type_frais_scolaire_id' => [
                'required',
                'exists:type_frais_scolaires,id',
            ],
            'niveau_id' => [
                'required',
                'exists:niveaux,id',
            ],
            'annee_scolaire_id' => [
                'required',
                'exists:annee_scolaires,id',
            ],
            'montant' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'devise' => [
                'required',
                Rule::in(['CDF', 'USD']),
            ],
            'periodicite' => [
                'required',
                Rule::in(['annuelle', 'trimestrielle', 'mensuelle', 'unique']),
            ],
            'reference_officielle' => [
                'nullable',
                'string',
            ],
            'date_reference' => [
                'nullable',
                'date',
            ],
            'statut' => [
                'required',
                'boolean',
            ],
        ]);

        // Vérifier les doublons en excluant le tarif actuel
        $existe = TarifFraisScolaire::where(
            'type_frais_scolaire_id',
            $donnees['type_frais_scolaire_id']
        )
            ->where('niveau_id', $donnees['niveau_id'])
            ->where('annee_scolaire_id', $donnees['annee_scolaire_id'])
            ->where('id', '!=', $tarifs_frais_scolaire->id)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'niveau_id' =>
                        'Un autre tarif existe déjà pour ce type de frais, ce degré et cette année scolaire.',
                ]);
        }

        $tarifs_frais_scolaire->update($donnees);

        return redirect()
            ->route('tarifs_frais_scolaires.index')
            ->with('success', 'Tarif scolaire modifié avec succès.');
    }

    // Supprimer un tarif non utilisé dans un paiement
    public function destroy(TarifFraisScolaire $tarifs_frais_scolaire)
    {
        if ($tarifs_frais_scolaire->paiements()->exists()) {
            return redirect()
                ->route('tarifs_frais_scolaires.index')
                ->with('error', 'Impossible de supprimer ce tarif : il est déjà associé à un paiement.');
        }

        $tarifs_frais_scolaire->delete();

        return redirect()
            ->route('tarifs_frais_scolaires.index')
            ->with('success', 'Tarif scolaire supprimé avec succès.');
    }
}
