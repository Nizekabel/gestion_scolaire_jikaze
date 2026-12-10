<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalActivite;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalActiviteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'module' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:100'],
        ]);

        $journaux = JournalActivite::query()
            ->with('user')
            ->when($filters['module'] ?? null, fn ($query, string $module) => $query
                ->where('module', $module))
            ->when($filters['action'] ?? null, fn ($query, string $action) => $query
                ->where('action', $action))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        $modules = JournalActivite::query()
            ->distinct()
            ->orderBy('module')
            ->pluck('module');
        $actions = JournalActivite::query()
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.journaux-activites.index', compact(
            'journaux',
            'modules',
            'actions'
        ));
    }
}
