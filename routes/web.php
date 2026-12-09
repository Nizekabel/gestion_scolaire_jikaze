<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\PeriodeScolaireController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ChangementClasseController;
use App\Http\Controllers\HistoriqueScolaireController;
use App\Http\Controllers\CertificatInscriptionController;
use App\Http\Controllers\ListeClasseController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\TypeFraisScolaireController;
use App\Http\Controllers\TarifFraisScolaireController;
use App\Http\Controllers\PaiementFraisScolaireController;
use App\Http\Controllers\CarnetRecuController;
use App\Http\Controllers\ExportCarnetRecuController;
use App\Http\Controllers\EtatFinancierController;
use App\Http\Controllers\EtatFinancierEleveController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\AffectationMatiereController;
use App\Http\Controllers\ClasseController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Gestion des élèves
Route::get('/eleves', [EleveController::class, 'index'])
    ->name('eleves.index');

Route::get('/eleves/create', [EleveController::class, 'create'])
    ->name('eleves.create');

Route::post('/eleves', [EleveController::class, 'store'])
    ->name('eleves.store');

Route::get('/eleves/{eleve}', [EleveController::class, 'show'])
    ->name('eleves.show');

Route::get('/eleves/{eleve}/edit', [EleveController::class, 'edit'])
    ->name('eleves.edit');

Route::put('/eleves/{eleve}', [EleveController::class, 'update'])
    ->name('eleves.update');

Route::delete('/eleves/{eleve}', [EleveController::class, 'destroy'])
    ->name('eleves.destroy');

// Historique scolaire d'un élève
Route::get(
    '/eleves/{eleve}/historique-scolaire',
    [HistoriqueScolaireController::class, 'show']
)->name('historiques_scolaires.show');

// Gestion des années scolaires
Route::resource('annees-scolaires', AnneeScolaireController::class)
    ->names('annees_scolaires');

// Activation d'une année scolaire
Route::patch(
    'annees-scolaires/{annees_scolaire}/activer',
    [AnneeScolaireController::class, 'activer']
)->name('annees_scolaires.activer');

// Gestion des périodes scolaires
Route::resource('periodes-scolaires', PeriodeScolaireController::class)
    ->parameters(['periodes-scolaires' => 'periode_scolaire'])
    ->names('periodes_scolaires');

// Activation d'une période scolaire
Route::patch(
    '/periodes-scolaires/{periode_scolaire}/activer',
    [PeriodeScolaireController::class, 'activer']
)->name('periodes_scolaires.activer');

// Gestion des évaluations
Route::resource('evaluations', EvaluationController::class);

// Réactivation d'une évaluation
Route::patch(
    '/evaluations/{evaluation}/activer',
    [EvaluationController::class, 'activer']
)->name('evaluations.activer');

// Gestion des notes des élèves
Route::resource('notes', NoteController::class);

// Gestion des inscriptions annuelles
Route::resource('inscriptions', InscriptionController::class);

// Certificat d'inscription
Route::get(
    'inscriptions/{inscription}/certificat',
    [CertificatInscriptionController::class, 'show']
)->name('certificats_inscriptions.show');

// État financier individuel d'un élève
Route::get(
    'inscriptions/{inscription}/etat-financier',
    [EtatFinancierEleveController::class, 'show']
)->name('etats_financiers.eleve');

// Changement de classe d'un élève
Route::get(
    'inscriptions/{inscription}/changement-classe',
    [ChangementClasseController::class, 'create']
)->name('changements_classes.create');

Route::post(
    'inscriptions/{inscription}/changement-classe',
    [ChangementClasseController::class, 'store']
)->name('changements_classes.store');

// Listes des élèves par classe
Route::get(
    '/listes-classes',
    [ListeClasseController::class, 'index']
)->name('listes_classes.index');

// Statistiques scolaires
Route::get(
    '/statistiques',
    [StatistiqueController::class, 'index']
)->name('statistiques.index');

// Gestion des matières
Route::resource('matieres', MatiereController::class)
    ->names('matieres');

// Affectation des matières aux niveaux et aux options
Route::get(
    '/affectations-matieres',
    [AffectationMatiereController::class, 'index']
)->name('affectations_matieres.index');

Route::post(
    '/affectations-matieres',
    [AffectationMatiereController::class, 'store']
)->name('affectations_matieres.store');

// Suppression individuelle d'une affectation
Route::delete(
    '/affectations-matieres/{type}/{parent}/{matiere}',
    [AffectationMatiereController::class, 'destroy']
)->name('affectations_matieres.destroy');

// Gestion des classes
Route::resource('classes', ClasseController::class)
    ->parameters(['classes' => 'classe'])
    ->names('classes');

// Réactivation d'une classe
Route::patch(
    '/classes/{classe}/activer',
    [ClasseController::class, 'activer']
)->name('classes.activer');

// Gestion des types de frais scolaires
Route::resource('types-frais-scolaires', TypeFraisScolaireController::class)
    ->names('types_frais_scolaires');

// Gestion des tarifs des frais scolaires
Route::resource('tarifs-frais-scolaires', TarifFraisScolaireController::class)
    ->names('tarifs_frais_scolaires');

// Gestion des paiements des frais scolaires
Route::resource('paiements-frais-scolaires', PaiementFraisScolaireController::class)
    ->names('paiements_frais_scolaires');

// Exportation Excel du carnet des reçus
Route::get(
    '/carnet-recus/exporter',
    [ExportCarnetRecuController::class, 'exporter']
)->name('carnet_reçus.exporter');

// Carnet des reçus
Route::get(
    '/carnet-recus',
    [CarnetRecuController::class, 'index']
)->name('carnet_reçus.index');

// États financiers généraux
Route::get(
    '/etats-financiers',
    [EtatFinancierController::class, 'index']
)->name('etats_financiers.index');
