<?php

use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ParametreController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EleveAuthController;
use App\Http\Controllers\ElevePortalController;
use App\Http\Controllers\FinanceDashboardController;
use App\Http\Controllers\PrefectDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecretaryDashboardController;
use App\Http\Controllers\TeacherPortalController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('accueil');

Route::middleware('guest')->group(function (): void {
    Route::get('/connexion', [AuthController::class, 'create'])
        ->name('connexion');

    Route::post('/connexion', [AuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('connexion.store');

    Route::get('/eleve/connexion', [EleveAuthController::class, 'create'])
        ->name('eleve.login');

    Route::post('/eleve/connexion', [EleveAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('eleve.login.store');
});

Route::post('/deconnexion', [AuthController::class, 'destroy'])
    ->middleware('web')
    ->name('deconnexion');

Route::middleware('auth')->group(function (): void {
    Route::get('/administration', [DashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('dashboard');

    Route::get('/comptabilite', [FinanceDashboardController::class, 'index'])
        ->middleware('role:accountant')
        ->name('finance.dashboard');

    Route::get('/enseignant', [TeacherPortalController::class, 'index'])
        ->middleware('role:teacher')
        ->name('teacher.dashboard');

    Route::get('/secretaire', [SecretaryDashboardController::class, 'index'])
        ->middleware('role:secretary')
        ->name('secretary.dashboard');

    Route::get('/prefet', [PrefectDashboardController::class, 'index'])
        ->middleware('role:prefect')
        ->name('prefect.dashboard');

    require __DIR__.'/admin.php';

    Route::middleware('role:admin,prefect,secretary,accountant,teacher')->group(function (): void {
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])
            ->name('profile.password.update');
        Route::put('/profil/photo', [ProfileController::class, 'updateAvatar'])
            ->name('profile.avatar.update');

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');
        Route::patch('/notifications/tout-lire', [NotificationController::class, 'readAll'])
            ->name('notifications.read-all');
        Route::patch('/notifications/{notification}', [NotificationController::class, 'read'])
            ->name('notifications.read');
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/parametres', [ParametreController::class, 'edit'])
            ->name('settings.edit');
        Route::put('/parametres', [ParametreController::class, 'update'])
            ->name('settings.update');
    });
});

Route::middleware(['auth', 'role:student'])
    ->prefix('eleve')
    ->name('eleve.')
    ->group(function (): void {
        Route::get('/mot-de-passe', [ElevePortalController::class, 'editPassword'])
            ->name('password.edit');

        Route::put('/mot-de-passe', [ElevePortalController::class, 'updatePassword'])
            ->name('password.update');
        Route::put('/photo-profil', [ElevePortalController::class, 'updateAvatar'])
            ->name('avatar.update');

        Route::middleware('password.changed')->group(function (): void {
            Route::get('/', [ElevePortalController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/notes', [ElevePortalController::class, 'notes'])
                ->name('notes');

            Route::get('/bulletin', [ElevePortalController::class, 'bulletin'])
                ->name('bulletin');

            Route::get('/profil', [ElevePortalController::class, 'profile'])
                ->name('profile');

            Route::get('/notifications', [ElevePortalController::class, 'notifications'])
                ->name('notifications');

            Route::patch('/notifications/{notification}', [ElevePortalController::class, 'readNotification'])
                ->name('notifications.read');
        });
    });
