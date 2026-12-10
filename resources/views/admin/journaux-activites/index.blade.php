@extends('layouts.app')

@section('title')
Journal d’activité - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Administration</p>
        <h1 class="h2 mb-2">Journal d’activité</h1>
        <p class="text-secondary mb-0">Historique des opérations importantes. Les entrées ne peuvent pas être modifiées.</p>
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="filtres-journal">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="filtres-journal">Filtres</h2>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('activity_logs.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" for="module">Module</label>
                    <select class="form-select" id="module" name="module">
                        <option value="">Tous les modules</option>
                        @foreach ($modules as $module)
                            <option value="{{ $module }}" @selected(request('module') === $module)>
                                {{ $module }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-5">
                    <label class="form-label fw-semibold" for="action">Action</label>
                    <select class="form-select" id="action" name="action">
                        <option value="">Toutes les actions</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>
                                {{ $action }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <button class="btn btn-primary w-100" type="submit">Filtrer</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-journal">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-journal">Entrées récentes</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Date et heure</th>
                            <th scope="col">Utilisateur</th>
                            <th scope="col">Rôle</th>
                            <th scope="col">Module</th>
                            <th scope="col">Action</th>
                            <th scope="col">Description</th>
                            <th scope="col">Adresse IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($journaux as $journal)
                            <tr>
                                <td class="text-nowrap">{{ $journal->created_at->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $journal->user?->name ?? 'Système' }}</td>
                                <td>{{ $journal->role ?? '—' }}</td>
                                <td>{{ $journal->module }}</td>
                                <td>{{ $journal->action }}</td>
                                <td>{{ $journal->description ?? '—' }}</td>
                                <td>{{ $journal->ip_address ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="7">
                                    Aucune opération enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $journaux->links() }}
            </div>
        </div>
    </section>
</div>
@endsection
