<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\PeriodeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PeriodeScolaireController extends Controller
{
    // Afficher toutes les périodes scolaires
    public function index(Request $request)
    {
        $query = PeriodeScolaire::with('anneeScolaire');

        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $periodes = $query
            ->orderBy('annee_scolaire_id')
            ->orderBy('numero')
            ->paginate(15)
            ->withQueryString();

        $annees = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('periodes_scolaires.index', compact('periodes', 'annees'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $annees = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('periodes_scolaires.create', compact('annees'));
    }

    // Enregistrer une nouvelle période
    public function store(Request $request)
    {
        $donnees = $this->validerPeriode($request);

        $donnees['statut'] = true;

        PeriodeScolaire::create($donnees);

        return redirect()
            ->route('periodes_scolaires.index')
            ->with('success', 'La période scolaire a été enregistrée avec succès.');
    }

    // Afficher les détails d'une période
    public function show(PeriodeScolaire $periode_scolaire)
    {
        $periode_scolaire->load('anneeScolaire');

        return view('periodes_scolaires.show', [
            'periode' => $periode_scolaire,
        ]);
    }

    // Afficher le formulaire de modification
    public function edit(PeriodeScolaire $periode_scolaire)
    {
        $annees = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('periodes_scolaires.edit', [
            'periode' => $periode_scolaire,
            'annees' => $annees,
        ]);
    }

    // Modifier une période scolaire
    public function update(Request $request, PeriodeScolaire $periode_scolaire)
    {
        $donnees = $this->validerPeriode($request, $periode_scolaire);

        $periode_scolaire->update($donnees);

        return redirect()
            ->route('periodes_scolaires.index')
            ->with('success', 'La période scolaire a été modifiée avec succès.');
    }

    // Désactiver une période scolaire
    public function destroy(PeriodeScolaire $periode_scolaire)
    {
        $periode_scolaire->update(['statut' => false]);

        return redirect()
            ->route('periodes_scolaires.index')
            ->with('success', 'La période scolaire a été désactivée avec succès.');
    }

    // Réactiver une période scolaire
    public function activer(PeriodeScolaire $periode_scolaire)
    {
        $periode_scolaire->update(['statut' => true]);

        return redirect()
            ->route('periodes_scolaires.index')
            ->with('success', 'La période scolaire a été réactivée avec succès.');
    }

    // Valider les informations d'une période
    private function validerPeriode(
        Request $request,
        ?PeriodeScolaire $periodeActuelle = null
    ): array {

        $validator = Validator::make($request->all(), [
            'annee_scolaire_id' => [
                'required',
                'exists:annee_scolaires,id',
            ],
            'numero' => [
                'required',
                'integer',
                'between:1,4',
            ],
            'semestre' => [
                'required',
                'integer',
                'in:1,2',
            ],
            'nom' => [
                'required',
                'string',
                'max:255',
            ],
            'date_debut' => [
                'required',
                'date',
            ],
            'date_fin' => [
                'required',
                'date',
                'after_or_equal:date_debut',
            ],
        ]);

        $validator->after(function ($validator) use ($request, $periodeActuelle) {

            // Vérifier que l'année scolaire existe
            $annee = AnneeScolaire::find($request->annee_scolaire_id);

            if (!$annee) {
                return;
            }

            // Vérifier la correspondance entre période et semestre
            if ($request->filled('numero') && $request->filled('semestre')) {

                $semestreAttendu = (int) $request->numero <= 2 ? 1 : 2;

                if ((int) $request->semestre !== $semestreAttendu) {
                    $validator->errors()->add(
                        'semestre',
                        'Les périodes 1 et 2 appartiennent au premier semestre, les périodes 3 et 4 au deuxième.'
                    );
                }
            }

            // Vérifier les dates seulement si elles sont valides
            if (
                $validator->errors()->has('date_debut')
                || $validator->errors()->has('date_fin')
                || !$request->filled('date_debut')
                || !$request->filled('date_fin')
            ) {
                return;
            }

            // Vérifier les limites de l'année scolaire
            if (
                $request->date_debut < $annee->date_debut->format('Y-m-d')
                || $request->date_fin > $annee->date_fin->format('Y-m-d')
            ) {
                $validator->errors()->add(
                    'date_debut',
                    'Les dates de la période doivent être comprises dans les limites de l’année scolaire.'
                );

                return;
            }

            // Vérifier le chevauchement avec une autre période
            $chevauchement = PeriodeScolaire::where(
                'annee_scolaire_id',
                $request->annee_scolaire_id
            )
                ->whereDate('date_debut', '<=', $request->date_fin)
                ->whereDate('date_fin', '>=', $request->date_debut);

            // Exclure la période actuelle lors d'une modification
            if ($periodeActuelle) {
                $chevauchement->where('id', '!=', $periodeActuelle->id);
            }

            if ($chevauchement->exists()) {
                $validator->errors()->add(
                    'date_debut',
                    'Cette période chevauche les dates d’une autre période de la même année scolaire.'
                );
            }

            // Vérifier que le numéro n'est pas déjà utilisé
            $doublon = PeriodeScolaire::where(
                'annee_scolaire_id',
                $request->annee_scolaire_id
            )
                ->where('numero', $request->numero);

            if ($periodeActuelle) {
                $doublon->where('id', '!=', $periodeActuelle->id);
            }

            if ($doublon->exists()) {
                $validator->errors()->add(
                    'numero',
                    'Ce numéro de période existe déjà pour cette année scolaire.'
                );
            }
        });

        return $validator->validate();
    }
}
