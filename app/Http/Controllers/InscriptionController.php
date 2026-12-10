<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Niveau;
use App\Models\User;
use App\Notifications\RoleNotification;
use App\Services\JournalActiviteService;
use App\Services\StudentAccountService;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class InscriptionController extends Controller
{
    // Afficher la liste des inscriptions avec filtres
    public function index(Request $request)
    {
        // Vérifier les dates des filtres
        $request->validate([
            'date_debut' => [
                'nullable',
                'date',
            ],
            'date_fin' => [
                'nullable',
                'date',
                'after_or_equal:date_debut',
            ],
        ], [
            'date_debut.date' => 'La date de début est invalide.',
            'date_fin.date' => 'La date de fin est invalide.',
            'date_fin.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ]);

        // Préparer la recherche des inscriptions
        $query = Inscription::with([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ]);

        // Filtrer par matricule ou nom de l'élève
        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->whereHas('eleve', function ($q) use ($recherche) {
                $q->where('matricule', 'like', "%{$recherche}%")
                    ->orWhere('nom', 'like', "%{$recherche}%")
                    ->orWhere('postnom', 'like', "%{$recherche}%")
                    ->orWhere('prenom', 'like', "%{$recherche}%");
            });
        }

        // Filtrer par année scolaire
        if ($request->filled('annee_scolaire_id')) {
            $query->where(
                'annee_scolaire_id',
                $request->annee_scolaire_id
            );
        }

        // Filtrer par classe
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        // Filtrer par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrer à partir d'une date
        if ($request->filled('date_debut')) {
            $query->whereDate(
                'date_inscription',
                '>=',
                $request->date_debut
            );
        }

        // Filtrer jusqu'à une date
        if ($request->filled('date_fin')) {
            $query->whereDate(
                'date_inscription',
                '<=',
                $request->date_fin
            );
        }

        // Récupérer les inscriptions
        $inscriptions = $query
            ->orderByDesc('date_inscription')
            ->paginate(15)
            ->withQueryString();

        // Récupérer les années scolaires pour le filtre
        $annees = AnneeScolaire::orderByDesc('date_debut')->get();

        // Récupérer les classes pour le filtre
        $classes = Classe::with('niveau', 'option')
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('inscriptions.index', compact(
            'inscriptions',
            'annees',
            'classes'
        ));
    }

    // Afficher le formulaire d'inscription
    public function create()
    {
        // Récupérer l'année scolaire active
        $annee = AnneeScolaire::where('statut', true)->first();

        // Récupérer les élèves actifs non encore inscrits cette année
        $eleves = Eleve::where('statut', true)
            ->whereDoesntHave('inscriptions', function ($query) use ($annee) {
                if ($annee) {
                    $query->where('annee_scolaire_id', $annee->id);
                }
            })
            ->with('inscriptions.classe.niveau', 'inscriptions.anneeScolaire')
            ->orderBy('nom')
            ->get();

        // Préparer les classes proposées pour chaque élève
        $progressions = [];

        if ($annee) {
            foreach ($eleves as $eleve) {

                // Chercher la dernière inscription d'une année précédente
                $derniereInscription = $eleve->inscriptions
                    ->filter(function ($inscription) use ($annee) {
                        return $inscription->statut === 'active'
                            && $inscription->anneeScolaire
                            && $inscription->anneeScolaire->date_debut < $annee->date_debut;
                    })
                    ->sortByDesc(function ($inscription) {
                        return $inscription->anneeScolaire->date_debut;
                    })
                    ->first();

                if (! $derniereInscription || ! $derniereInscription->classe) {
                    continue;
                }

                $ancienneClasse = $derniereInscription->classe;
                $ancienNiveau = $ancienneClasse->niveau;

                if (! $ancienNiveau) {
                    continue;
                }

                // Chercher le niveau suivant
                $niveauSuivant = Niveau::where(
                    'ordre',
                    $ancienNiveau->ordre + 1
                )->first();

                if (! $niveauSuivant) {
                    continue;
                }

                // Chercher une classe équivalente au niveau suivant
                $classeSuivante = Classe::where('niveau_id', $niveauSuivant->id)
                    ->where('option_id', $ancienneClasse->option_id)
                    ->where('nom', $ancienneClasse->nom)
                    ->where('statut', true)
                    ->first();

                if ($classeSuivante) {
                    $progressions[$eleve->id] = $classeSuivante->id;
                }
            }
        }

        // Récupérer les classes actives
        $classes = Classe::with('niveau', 'option')
            ->where('statut', true)
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('inscriptions.create', compact(
            'annee',
            'eleves',
            'classes',
            'progressions'
        ));
    }

    // Enregistrer une inscription
    public function store(Request $request)
    {
        // Vérifier qu'une année scolaire est active
        $annee = AnneeScolaire::where('statut', true)->first();

        if (! $annee) {
            return redirect()
                ->route('inscriptions.create')
                ->with('error', 'Aucune année scolaire active. Impossible de procéder à l’inscription.');
        }

        // Vérifier les données du formulaire
        $donnees = $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                'exists:eleves,id',
            ],
            'classe_id' => [
                'required',
                'integer',
                'exists:classes,id',
            ],
            'date_inscription' => [
                'required',
                'date',
            ],
        ], [
            'eleve_id.required' => 'Veuillez sélectionner un élève.',
            'eleve_id.exists' => 'L’élève sélectionné est introuvable.',
            'classe_id.required' => 'Veuillez sélectionner une classe.',
            'classe_id.exists' => 'La classe sélectionnée est introuvable.',
            'date_inscription.required' => 'La date d’inscription est obligatoire.',
            'date_inscription.date' => 'La date d’inscription est invalide.',
        ]);

        // Vérifier que l'élève est actif
        $eleve = Eleve::where('id', $donnees['eleve_id'])
            ->where('statut', true)
            ->first();

        if (! $eleve) {
            return back()
                ->withInput()
                ->with('error', 'L’élève sélectionné est inactif ou introuvable.');
        }

        // Vérifier que l'élève n'est pas déjà inscrit pour cette année
        $dejaInscrit = Inscription::where('eleve_id', $donnees['eleve_id'])
            ->where('annee_scolaire_id', $annee->id)
            ->exists();

        if ($dejaInscrit) {
            return back()
                ->withInput()
                ->with('error', 'Cet élève est déjà inscrit pour cette année scolaire.');
        }

        // Vérifier que la classe est active
        $classe = Classe::where('id', $donnees['classe_id'])
            ->where('statut', true)
            ->first();

        if (! $classe) {
            return back()
                ->withInput()
                ->with('error', 'La classe sélectionnée est inactive ou introuvable.');
        }

        // Enregistrer l'inscription
        $inscription = DB::transaction(function () use ($donnees, $annee, $eleve): Inscription {
            $inscription = Inscription::create([
                'eleve_id' => $donnees['eleve_id'],
                'classe_id' => $donnees['classe_id'],
                'annee_scolaire_id' => $annee->id,
                'date_inscription' => $donnees['date_inscription'],
                'statut' => 'active',
            ]);

            app(StudentAccountService::class)->ensureFor($eleve);

            return $inscription;
        });

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'création inscription',
            'Inscriptions',
            'Création d’une inscription scolaire.',
            ['inscription_id' => $inscription->id, 'eleve_id' => $inscription->eleve_id]
        );

        Notification::send(
            User::query()
                ->where('role', UserRole::Secretary->value)
                ->where('is_active', true)
                ->get(),
            new RoleNotification(
                'Nouvelle inscription',
                "Une inscription a été enregistrée pour {$eleve->nom} {$eleve->prenom}.",
                'success',
                route('inscriptions.show', $inscription)
            )
        );

        return redirect()
            ->route('inscriptions.index')
            ->with('success', 'Inscription enregistrée avec succès.');
    }

    // Afficher les détails d'une inscription
    public function show(Inscription $inscription)
    {
        $inscription->load([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ]);

        return view('inscriptions.show', compact('inscription'));
    }

    // Afficher le formulaire de modification
    public function edit(Inscription $inscription)
    {
        // Empêcher la modification d'une inscription annulée
        if ($inscription->statut === 'annulee') {
            return redirect()
                ->route('inscriptions.show', $inscription->id)
                ->with('error', 'Impossible de modifier une inscription annulée.');
        }

        $inscription->load('eleve', 'anneeScolaire');

        $classes = Classe::with('niveau', 'option')
            ->where('statut', true)
            ->orderBy('niveau_id')
            ->orderBy('nom')
            ->get();

        return view('inscriptions.edit', compact(
            'inscription',
            'classes'
        ));
    }

    // Modifier une inscription
    public function update(Request $request, Inscription $inscription)
    {
        // Empêcher la modification d'une inscription annulée
        if ($inscription->statut === 'annulee') {
            return redirect()
                ->route('inscriptions.show', $inscription->id)
                ->with('error', 'Impossible de modifier une inscription annulée.');
        }

        // Vérifier les données envoyées
        $donnees = $request->validate([
            'classe_id' => [
                'required',
                'integer',
                'exists:classes,id',
            ],
            'date_inscription' => [
                'required',
                'date',
            ],
        ], [
            'classe_id.required' => 'Veuillez sélectionner une classe.',
            'classe_id.exists' => 'La classe sélectionnée est introuvable.',
            'date_inscription.required' => 'La date d’inscription est obligatoire.',
            'date_inscription.date' => 'La date d’inscription est invalide.',
        ]);

        // Vérifier que la classe est active
        $classe = Classe::where('id', $donnees['classe_id'])
            ->where('statut', true)
            ->first();

        if (! $classe) {
            return back()
                ->withInput()
                ->with('error', 'La classe sélectionnée est inactive ou introuvable.');
        }

        // Mettre à jour l'inscription
        $inscription->update([
            'classe_id' => $donnees['classe_id'],
            'date_inscription' => $donnees['date_inscription'],
        ]);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'modification inscription',
            'Inscriptions',
            'Modification d’une inscription scolaire.',
            ['inscription_id' => $inscription->id, 'eleve_id' => $inscription->eleve_id]
        );

        return redirect()
            ->route('inscriptions.show', $inscription->id)
            ->with('success', 'Inscription modifiée avec succès.');
    }

    // Annuler une inscription sans supprimer son historique
    public function destroy(Inscription $inscription)
    {
        if ($inscription->statut === 'annulee') {
            return redirect()
                ->route('inscriptions.index')
                ->with('error', 'Cette inscription est déjà annulée.');
        }

        $inscription->update([
            'statut' => 'annulee',
        ]);

        app(JournalActiviteService::class)->enregistrer(
            auth()->user(),
            'annulation inscription',
            'Inscriptions',
            'Annulation d’une inscription scolaire.',
            ['inscription_id' => $inscription->id, 'eleve_id' => $inscription->eleve_id]
        );

        return redirect()
            ->route('inscriptions.index')
            ->with('success', 'Inscription annulée avec succès. Son historique est conservé.');
    }
}
