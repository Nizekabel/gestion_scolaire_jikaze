<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sauvegarde;
use App\Models\User;
use App\Notifications\AdminSystemNotification;
use App\Services\JournalActiviteService;
use App\Services\SauvegardeBaseService;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use RuntimeException;

class SauvegardeController extends Controller
{
    public function index(): View
    {
        $sauvegardes = Sauvegarde::query()
            ->with('createdBy')
            ->latest('created_at')
            ->paginate(20);

        $derniereSauvegarde = Sauvegarde::query()
            ->where('statut', 'reussie')
            ->latest('completed_at')
            ->first();

        return view('admin.sauvegardes.index', compact(
            'sauvegardes',
            'derniereSauvegarde'
        ));
    }

    public function store(
        SauvegardeBaseService $service
    ): RedirectResponse {
        try {
            $service->creer('manuelle', auth()->user());

            return redirect()
                ->route('backups.index')
                ->with('success', 'La sauvegarde MySQL a été créée avec succès.');
        } catch (RuntimeException $exception) {
            app(JournalActiviteService::class)->enregistrer(
                auth()->user(),
                'échec sauvegarde',
                'Sauvegardes',
                'La sauvegarde MySQL a échoué.',
                ['erreur' => $exception->getMessage()]
            );
            Notification::send(
                User::query()
                    ->where('role', UserRole::Administrator->value)
                    ->where('is_active', true)
                    ->get(),
                new AdminSystemNotification(
                    'Échec de sauvegarde',
                    'La sauvegarde MySQL a échoué.',
                    'danger',
                    route('backups.index')
                )
            );

            return redirect()
                ->route('backups.index')
                ->withErrors(['backup' => $exception->getMessage()]);
        }
    }

    public function restore(
        Request $request,
        Sauvegarde $sauvegarde,
        SauvegardeBaseService $service
    ): RedirectResponse {
        $request->validate([
            'confirmation' => ['accepted'],
        ], [
            'confirmation.accepted' => 'Vous devez confirmer explicitement la restauration.',
        ]);

        try {
            $service->restaurer($sauvegarde, auth()->user());

            return redirect()
                ->route('backups.index')
                ->with('success', 'La restauration MySQL a été effectuée avec succès.');
        } catch (RuntimeException $exception) {
            app(JournalActiviteService::class)->enregistrer(
                auth()->user(),
                'échec restauration',
                'Sauvegardes',
                'La restauration MySQL a échoué.',
                ['sauvegarde_id' => $sauvegarde->id, 'erreur' => $exception->getMessage()]
            );

            return redirect()
                ->route('backups.index')
                ->withErrors(['restore' => $exception->getMessage()]);
        }
    }
}
