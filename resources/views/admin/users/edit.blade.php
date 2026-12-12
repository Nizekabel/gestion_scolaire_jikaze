@extends('layouts.app')

@section('title')
Modifier un utilisateur - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Administration</p>
            <h1 class="h2 mb-2">Modifier un utilisateur</h1>
            <p class="text-secondary mb-0">{{ $user->name }} — {{ $user->role->label() }}</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Retour à la liste</a>
    </div>

    @include('admin.users.partials.form', [
        'action' => route('users.update', $user),
        'method' => 'PUT',
        'submitLabel' => 'Enregistrer les modifications',
        'user' => $user,
    ])

    <section class="card border-0 shadow-sm mt-4" aria-labelledby="reinitialiser-mot-de-passe">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="reinitialiser-mot-de-passe">Réinitialiser le mot de passe</h2>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('users.password.reset', $user) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold" for="password">Nouveau mot de passe</label>
                        <input
                            class="form-control @error('password') is-invalid @enderror"
                            type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold" for="password_confirmation">Confirmation</label>
                        <input
                            class="form-control"
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <button class="btn btn-warning mt-3" type="submit">Réinitialiser le mot de passe</button>
            </form>
        </div>
    </section>

    @if ($user->role === \App\UserRole::Teacher)
        <section
            class="card border-0 shadow-sm mt-4"
            id="affectations-enseignant"
            aria-labelledby="titre-affectations-enseignant"
        >
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h2 class="h5 mb-0" id="titre-affectations-enseignant">Cours et classes de l’enseignant</h2>
            </div>
            <div class="card-body p-4">
                <p class="text-secondary mb-3">
                    Choisissez une classe pour afficher les matières qui y sont enseignées, puis ajoutez chaque affectation.
                </p>
                <form method="POST" action="{{ route('users.assignments.store', $user) }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold" for="classe_id">Classe</label>
                            <select
                                class="form-select @error('classe_id') is-invalid @enderror"
                                id="classe_id"
                                name="classe_id"
                                required
                            >
                                <option value="">Choisir une classe</option>
                                @foreach ($classes as $classe)
                                    <option
                                        value="{{ $classe->id }}"
                                        data-matieres="{{ json_encode($matieresParClasse[$classe->id]) }}"
                                        @selected((string) old('classe_id') === (string) $classe->id)
                                    >
                                        {{ $classe->nom }} — {{ $classe->niveau?->nom }}
                                        {{ $classe->option ? '— '.$classe->option->nom : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classe_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold" for="matiere_id">Matière</label>
                            <select
                                class="form-select @error('matiere_id') is-invalid @enderror"
                                id="matiere_id"
                                name="matiere_id"
                                required
                            >
                                <option value="">Choisir une matière</option>
                                @foreach ($matieres as $matiere)
                                    <option
                                        value="{{ $matiere->id }}"
                                        @selected((string) old('matiere_id') === (string) $matiere->id)
                                    >{{ $matiere->nom }}</option>
                                @endforeach
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="matieres-disponibles-message" aria-live="polite">
                                Choisissez d’abord une classe.
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary mt-3" type="submit">Ajouter l’affectation</button>
                </form>

                <div class="table-responsive mt-4">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Classe</th>
                                <th scope="col">Matière</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($affectations as $affectation)
                                <tr>
                                    <th scope="row">{{ $affectation->classe->nom }}</th>
                                    <td>{{ $affectation->matiere->nom }}</td>
                                    <td>
                                        <form
                                            method="POST"
                                            action="{{ route('users.assignments.destroy', [$user, $affectation]) }}"
                                            onsubmit="return confirm('Voulez-vous supprimer cette affectation ?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-secondary py-4" colspan="3">
                                        Aucune affectation enregistrée.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif
</div>

<script>
    const classeSelect = document.getElementById('classe_id');
    const matiereSelect = document.getElementById('matiere_id');
    const matieresMessage = document.getElementById('matieres-disponibles-message');

    if (classeSelect && matiereSelect && matieresMessage) {
        const matiereOptions = Array.from(matiereSelect.options).filter((option) => option.value !== '');

        const mettreAJourMatieres = () => {
            const classeOption = classeSelect.selectedOptions[0];
            const matieresIds = classeOption?.dataset.matieres
                ? JSON.parse(classeOption.dataset.matieres)
                : [];
            const matieresAutorisees = new Set(matieresIds.map(String));

            matiereOptions.forEach((option) => {
                const estDisponible = matieresAutorisees.has(option.value);
                option.hidden = !estDisponible;
                option.disabled = !estDisponible;
            });

            if (!matieresAutorisees.has(matiereSelect.value)) {
                matiereSelect.value = '';
            }

            matiereSelect.disabled = classeSelect.value === '' || matieresAutorisees.size === 0;
            matieresMessage.textContent = classeSelect.value === ''
                ? 'Choisissez d’abord une classe.'
                : matieresAutorisees.size === 0
                    ? 'Aucune matière n’est associée au niveau ou à l’option de cette classe.'
                    : `${matieresAutorisees.size} matière(s) disponible(s) pour cette classe.`;
        };

        classeSelect.addEventListener('change', mettreAJourMatieres);
        mettreAJourMatieres();
    }
</script>
@endsection
