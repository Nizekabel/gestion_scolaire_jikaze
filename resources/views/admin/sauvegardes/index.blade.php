@extends('layouts.app')

@section('title')
Sauvegardes MySQL - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Administration</p>
            <h1 class="h2 mb-2">Sauvegardes MySQL</h1>
            <p class="text-secondary mb-0">
                Les fichiers sont conservés hors du dossier public. Une sauvegarde quotidienne est planifiée à 02:00.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('backups.store') }}"
            data-manual-backup-form
        >
            @csrf
            <button class="btn btn-primary" type="submit" data-manual-backup-button>
                Créer une sauvegarde maintenant
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="alert alert-info" role="status">
        <strong>Dernière sauvegarde réussie :</strong>
        {{ $derniereSauvegarde?->completed_at?->format('d/m/Y H:i') ?? 'Aucune sauvegarde' }}
    </div>

    <section class="card border-0 shadow-sm" aria-labelledby="liste-sauvegardes">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="liste-sauvegardes">Sauvegardes disponibles</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Type</th>
                            <th scope="col">Taille</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sauvegardes as $sauvegarde)
                            <tr>
                                <td>{{ $sauvegarde->created_at->format('d/m/Y H:i') }}</td>
                                <th scope="row">{{ $sauvegarde->nom }}</th>
                                <td>{{ ucfirst($sauvegarde->type) }}</td>
                                <td>
                                    {{ $sauvegarde->taille === null ? '—' : number_format($sauvegarde->taille / 1024, 1, ',', ' ').' Ko' }}
                                </td>
                                <td>
                                    @if ($sauvegarde->statut === 'reussie')
                                        <span class="badge text-bg-success">Réussie</span>
                                    @elseif ($sauvegarde->statut === 'en_cours')
                                        <span class="badge text-bg-warning">En cours</span>
                                    @else
                                        <span class="badge text-bg-danger">Échouée</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($sauvegarde->statut === 'reussie')
                                        <form
                                            method="POST"
                                            action="{{ route('backups.restore', $sauvegarde) }}"
                                            onsubmit="return confirm('La restauration remplacera toutes les données actuelles. Continuer ?');"
                                        >
                                            @csrf
                                            <div class="form-check mb-2">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="confirmation-{{ $sauvegarde->id }}"
                                                    name="confirmation"
                                                    value="1"
                                                    required
                                                >
                                                <label class="form-check-label small" for="confirmation-{{ $sauvegarde->id }}">
                                                    Je confirme le remplacement des données actuelles.
                                                </label>
                                            </div>
                                            <button class="btn btn-sm btn-outline-danger" type="submit">
                                                Restaurer
                                            </button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="6">
                                    Aucune sauvegarde disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $sauvegardes->links() }}
            </div>
        </div>
    </section>
</div>

<script>
    document.querySelectorAll('[data-manual-backup-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-manual-backup-button]');

            if (button) {
                button.disabled = true;
                button.textContent = 'Création en cours…';
            }
        });
    });
</script>
@endsection
