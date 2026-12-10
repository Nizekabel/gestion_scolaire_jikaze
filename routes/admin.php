<?php

use App\Http\Controllers\Admin\JournalActiviteController;
use App\Http\Controllers\Admin\SauvegardeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AffectationMatiereController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\CahierCotesController;
use App\Http\Controllers\CarnetRecuController;
use App\Http\Controllers\CertificatInscriptionController;
use App\Http\Controllers\ChangementClasseController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\EtatFinancierController;
use App\Http\Controllers\EtatFinancierEleveController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ExportCarnetRecuController;
use App\Http\Controllers\HistoriqueScolaireController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ListeClasseController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PaiementFraisScolaireController;
use App\Http\Controllers\PeriodeScolaireController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\TarifFraisScolaireController;
use App\Http\Controllers\TypeFraisScolaireController;
use Illuminate\Support\Facades\Route;

Route::prefix('utilisateurs')
    ->name('users.')
    ->middleware('role:admin')
    ->group(function (): void {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/creer', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/modifier', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');

        Route::patch('/{user}/statut', [UserController::class, 'updateStatus'])
            ->name('status.update');

        Route::put('/{user}/mot-de-passe', [UserController::class, 'resetPassword'])
            ->name('password.reset');

        Route::post('/{user}/affectations', [UserController::class, 'storeAssignment'])
            ->name('assignments.store');

        Route::delete(
            '/{user}/affectations/{affectation}',
            [UserController::class, 'destroyAssignment']
        )->name('assignments.destroy');
    });

Route::get('/journaux-activites', [JournalActiviteController::class, 'index'])
    ->middleware('role:admin')
    ->name('activity_logs.index');

Route::prefix('sauvegardes')
    ->name('backups.')
    ->middleware('role:admin')
    ->group(function (): void {
        Route::get('/', [SauvegardeController::class, 'index'])->name('index');
        Route::post('/', [SauvegardeController::class, 'store'])->name('store');
        Route::post('/{sauvegarde}/restaurer', [SauvegardeController::class, 'restore'])
            ->name('restore');
    });

Route::middleware('role:admin,prefect,secretary')->group(function (): void {
    Route::prefix('bulletins')->name('bulletins.')->group(function (): void {
        Route::get('/', [BulletinController::class, 'index'])
            ->name('index');

        Route::get('/{annee}/{classe}/{inscription}', [BulletinController::class, 'show'])
            ->whereNumber(['annee', 'classe', 'inscription'])
            ->name('show');
    });

    Route::prefix('cahiers-cotes')->name('cahiers_cotes.')->group(function (): void {
        Route::get('/', [CahierCotesController::class, 'index'])
            ->name('index');

        Route::get('/{annee}/{classe}/{matiere}', [CahierCotesController::class, 'show'])
            ->whereNumber(['annee', 'classe', 'matiere'])
            ->name('show');

        Route::get('/{annee}/{classe}/{matiere}/exporter', [CahierCotesController::class, 'exporter'])
            ->whereNumber(['annee', 'classe', 'matiere'])
            ->name('exporter');
    });

    Route::resource('eleves', EleveController::class)
        ->parameters(['eleves' => 'eleve'])
        ->except(['index', 'show']);

    Route::get(
        '/eleves/{eleve}/historique-scolaire',
        [HistoriqueScolaireController::class, 'show']
    )->name('historiques_scolaires.show');

    Route::resource('annees-scolaires', AnneeScolaireController::class)
        ->names('annees_scolaires');

    Route::patch(
        'annees-scolaires/{annees_scolaire}/activer',
        [AnneeScolaireController::class, 'activer']
    )->name('annees_scolaires.activer');

    Route::resource('periodes-scolaires', PeriodeScolaireController::class)
        ->parameters(['periodes-scolaires' => 'periode_scolaire'])
        ->names('periodes_scolaires');

    Route::patch(
        '/periodes-scolaires/{periode_scolaire}/activer',
        [PeriodeScolaireController::class, 'activer']
    )->name('periodes_scolaires.activer');

    Route::resource('evaluations', EvaluationController::class)
        ->except(['index', 'show', 'create', 'store']);

    Route::patch(
        '/evaluations/{evaluation}/activer',
        [EvaluationController::class, 'activer']
    )->name('evaluations.activer');

    Route::resource('inscriptions', InscriptionController::class);

    Route::get(
        'inscriptions/{inscription}/certificat',
        [CertificatInscriptionController::class, 'show']
    )->name('certificats_inscriptions.show');

    Route::get(
        'inscriptions/{inscription}/etat-financier',
        [EtatFinancierEleveController::class, 'show']
    )->name('etats_financiers.eleve');

    Route::get(
        'inscriptions/{inscription}/changement-classe',
        [ChangementClasseController::class, 'create']
    )->name('changements_classes.create');

    Route::post(
        'inscriptions/{inscription}/changement-classe',
        [ChangementClasseController::class, 'store']
    )->name('changements_classes.store');

    Route::get(
        '/listes-classes',
        [ListeClasseController::class, 'index']
    )->name('listes_classes.index');

    Route::resource('matieres', MatiereController::class)
        ->names('matieres')
        ->except(['index', 'show']);

    Route::get(
        '/affectations-matieres',
        [AffectationMatiereController::class, 'index']
    )->name('affectations_matieres.index');

    Route::post(
        '/affectations-matieres',
        [AffectationMatiereController::class, 'store']
    )->name('affectations_matieres.store');

    Route::delete(
        '/affectations-matieres/{type}/{parent}/{matiere}',
        [AffectationMatiereController::class, 'destroy']
    )->name('affectations_matieres.destroy');

    Route::resource('classes', ClasseController::class)
        ->parameters(['classes' => 'classe'])
        ->names('classes')
        ->except(['index', 'show']);

    Route::patch(
        '/classes/{classe}/activer',
        [ClasseController::class, 'activer']
    )->name('classes.activer');

});

Route::middleware('role:admin,prefect,secretary,teacher')->group(function (): void {
    Route::get('/eleves', [EleveController::class, 'index'])->name('eleves.index');
    Route::get('/eleves/{eleve}', [EleveController::class, 'show'])
        ->whereNumber('eleve')
        ->name('eleves.show');

    Route::get('/matieres', [MatiereController::class, 'index'])->name('matieres.index');
    Route::get('/matieres/{matiere}', [MatiereController::class, 'show'])
        ->whereNumber('matiere')
        ->name('matieres.show');

    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/evaluations/{evaluation}', [EvaluationController::class, 'show'])
        ->whereNumber('evaluation')
        ->name('evaluations.show');

    Route::get('/classes', [ClasseController::class, 'index'])->name('classes.index');
    Route::get('/classes/{classe}', [ClasseController::class, 'show'])
        ->whereNumber('classe')
        ->name('classes.show');

    Route::resource('notes', NoteController::class);

    Route::get('/evaluations/create', [EvaluationController::class, 'create'])
        ->name('evaluations.create');
    Route::post('/evaluations', [EvaluationController::class, 'store'])
        ->name('evaluations.store');

    Route::prefix('bulletins')->name('bulletins.')->group(function (): void {
        Route::get('/', [BulletinController::class, 'index'])->name('index');
        Route::get('/{annee}/{classe}/{inscription}', [BulletinController::class, 'show'])
            ->whereNumber(['annee', 'classe', 'inscription'])
            ->name('show');
    });

    Route::prefix('cahiers-cotes')->name('cahiers_cotes.')->group(function (): void {
        Route::get('/', [CahierCotesController::class, 'index'])->name('index');
        Route::get('/{annee}/{classe}/{matiere}', [CahierCotesController::class, 'show'])
            ->whereNumber(['annee', 'classe', 'matiere'])
            ->name('show');
        Route::get('/{annee}/{classe}/{matiere}/exporter', [CahierCotesController::class, 'exporter'])
            ->whereNumber(['annee', 'classe', 'matiere'])
            ->name('exporter');
    });
});

Route::middleware('role:admin,prefect,secretary,accountant')->group(function (): void {
    Route::get(
        '/statistiques',
        [StatistiqueController::class, 'index']
    )->name('statistiques.index');
});

Route::middleware('role:admin,accountant')->group(function (): void {
    Route::resource('types-frais-scolaires', TypeFraisScolaireController::class)
        ->names('types_frais_scolaires')
        ->except(['index', 'show']);

    Route::resource('tarifs-frais-scolaires', TarifFraisScolaireController::class)
        ->names('tarifs_frais_scolaires')
        ->except(['index', 'show']);

    Route::resource('paiements-frais-scolaires', PaiementFraisScolaireController::class)
        ->names('paiements_frais_scolaires')
        ->except(['index', 'show']);
});

Route::middleware('role:admin,prefect,accountant')->group(function (): void {
    Route::get(
        '/types-frais-scolaires',
        [TypeFraisScolaireController::class, 'index']
    )->name('types_frais_scolaires.index');

    Route::get(
        '/types-frais-scolaires/{types_frais_scolaire}',
        [TypeFraisScolaireController::class, 'show']
    )->name('types_frais_scolaires.show');

    Route::get(
        '/tarifs-frais-scolaires',
        [TarifFraisScolaireController::class, 'index']
    )->name('tarifs_frais_scolaires.index');

    Route::get(
        '/tarifs-frais-scolaires/{tarifs_frais_scolaire}',
        [TarifFraisScolaireController::class, 'show']
    )->name('tarifs_frais_scolaires.show');

    Route::get(
        '/paiements-frais-scolaires',
        [PaiementFraisScolaireController::class, 'index']
    )->name('paiements_frais_scolaires.index');

    Route::get(
        '/paiements-frais-scolaires/{paiements_frais_scolaire}',
        [PaiementFraisScolaireController::class, 'show']
    )->name('paiements_frais_scolaires.show');

    Route::get(
        '/carnet-recus/exporter',
        [ExportCarnetRecuController::class, 'exporter']
    )->name('carnet_recus.exporter');

    Route::get(
        '/carnet-recus',
        [CarnetRecuController::class, 'index']
    )->name('carnet_recus.index');

    Route::get(
        '/etats-financiers',
        [EtatFinancierController::class, 'index']
    )->name('etats_financiers.index');
});
