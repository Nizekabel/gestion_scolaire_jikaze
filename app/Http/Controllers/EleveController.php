<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Classe;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EleveController extends Controller
{
    /**
     * Règles communes de validation pour un élève.
     */
    private function reglesValidation(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'postnom' => ['nullable', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],

            'date_naissance' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'lieu_naissance' => ['nullable', 'string', 'max:255'],

            'sexe' => ['required', Rule::in(['M', 'F'])],

            'adresse' => ['nullable', 'string', 'max:255'],

            'telephone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\s().-]+$/',
            ],

            'nom_pere' => ['nullable', 'string', 'max:255'],
            'nom_mere' => ['nullable', 'string', 'max:255'],

            'telephone_parent' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\s().-]+$/',
            ],

            'classe_id' => [
                'required',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('statut', true),
            ],
        ];
    }

    /**
     * Messages personnalisés des erreurs.
     */
    private function messagesValidation(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',

            'date_naissance.date' => 'La date de naissance est invalide.',
            'date_naissance.before_or_equal' => 'La date de naissance ne peut pas être dans le futur.',

            'sexe.required' => 'Veuillez sélectionner le sexe.',
            'sexe.in' => 'Le sexe sélectionné est invalide.',

            'telephone.regex' => 'Le numéro de téléphone contient des caractères non autorisés.',
            'telephone_parent.regex' => 'Le numéro de téléphone du parent contient des caractères non autorisés.',

            'classe_id.required' => 'Veuillez sélectionner une classe.',
            'classe_id.exists' => 'La classe sélectionnée est inexistante ou inactive.',
        ];
    }

    /**
     * Afficher la liste des élèves avec recherche et filtres.
     */
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');
        $statut = $request->input('statut');
        $classeId = $request->input('classe_id');
        $optionId = $request->input('option_id');

        $eleves = Eleve::with('classe.niveau', 'classe.option')
            ->when($recherche, function ($query, $recherche) {
                $query->where(function ($sousQuery) use ($recherche) {
                    $sousQuery->where('matricule', 'like', "%{$recherche}%")
                        ->orWhere('nom', 'like', "%{$recherche}%")
                        ->orWhere('postnom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%");
                });
            })
            ->when($statut !== null && $statut !== '', function ($query) use ($statut) {
                $query->where('statut', $statut);
            })
            ->when($classeId !== null && $classeId !== '', function ($query) use ($classeId) {
                $query->where('classe_id', $classeId);
            })
            ->when($optionId !== null && $optionId !== '', function ($query) use ($optionId) {
                $query->whereHas('classe', function ($sousQuery) use ($optionId) {
                    $sousQuery->where('option_id', $optionId);
                });
            })
            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        $classes = Classe::with('niveau', 'option')
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        $options = Option::with('section')
            ->where('statut', true)
            ->orderBy('nom')
            ->get();

        return view('eleves.index', compact(
            'eleves',
            'recherche',
            'statut',
            'classeId',
            'optionId',
            'classes',
            'options'
        ));
    }

    /**
     * Afficher le formulaire d'inscription.
     */
    public function create()
    {
        $classes = Classe::with('niveau', 'option')
            ->where('statut', true)
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('eleves.create', compact('classes'));
    }

    /**
     * Enregistrer un nouvel élève.
     */
    public function store(Request $request)
    {
        $donnees = $request->validate(
            $this->reglesValidation(),
            $this->messagesValidation()
        );

        Eleve::create($donnees);

        return redirect()
            ->route('eleves.index')
            ->with('success', 'Élève enregistré avec succès.');
    }

    /**
     * Afficher les détails d'un élève.
     */
    public function show(Eleve $eleve)
    {
        $eleve->load('classe.niveau', 'classe.option');

        return view('eleves.show', compact('eleve'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Eleve $eleve)
    {
        $classes = Classe::with('niveau', 'option')
            ->where('statut', true)
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('eleves.edit', compact('eleve', 'classes'));
    }

    /**
     * Modifier un élève.
     */
    public function update(Request $request, Eleve $eleve)
    {
        $donnees = $request->validate(
            $this->reglesValidation(),
            $this->messagesValidation()
        );

        $eleve->update($donnees);

        return redirect()
            ->route('eleves.show', $eleve->id)
            ->with('success', 'Les informations de l’élève ont été modifiées avec succès.');
    }

    /**
     * Désactiver le dossier d'un élève.
     */
    public function destroy(Eleve $eleve)
    {
        $eleve->update([
            'statut' => false,
        ]);

        return redirect()
            ->route('eleves.index')
            ->with('success', 'Le dossier de l’élève a été désactivé avec succès.');
    }
}
