@extends('layouts.app')

@section('title')
Affectation des matières - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active" aria-current="page">Affectation des matières</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Affectation des matières</h1>
            <p class="text-secondary mb-0">INSTITUT JIKAZE · Kiwanja</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('matieres.index') }}">Retour aux matières</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="alert alert-info" role="note">
        Sélectionnez un niveau pour affecter les matières communes à ce niveau, ou une option pour affecter les matières spécifiques à cette option.
        Les affectations déjà enregistrées seront conservées.
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="nouvelle-affectation">
        <div class="card-header border-0 pt-4 px-4">
            <h2 class="h5 mb-0" id="nouvelle-affectation">Nouvelle affectation</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('affectations_matieres.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-12 col-lg-6">
                    <label class="form-label fw-semibold" for="type_affectation">Type d'affectation <span class="text-danger">*</span></label>
                    <select
                        class="form-select @error('type_affectation') is-invalid @enderror"
                        name="type_affectation"
                        id="type_affectation"
                        required
                    >
                        <option value="">-- Choisir le type --</option>
                        <option value="niveau" {{ old('type_affectation') === 'niveau' ? 'selected' : '' }}>
                            Matières communes à un niveau
                        </option>
                        <option value="option" {{ old('type_affectation') === 'option' ? 'selected' : '' }}>
                            Matières spécifiques à une option
                        </option>
                    </select>
                    @error('type_affectation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-lg-6 d-none" id="champ-niveau">
                    <label class="form-label fw-semibold" for="niveau_id">Degré / Niveau <span class="text-danger">*</span></label>
                    <select
                        class="form-select @error('niveau_id') is-invalid @enderror"
                        name="niveau_id"
                        id="niveau_id"
                    >
                        <option value="">-- Choisir le niveau --</option>
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                {{ $niveau->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('niveau_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-lg-6 d-none" id="champ-option">
                    <label class="form-label fw-semibold" for="option_id">Option <span class="text-danger">*</span></label>
                    <select
                        class="form-select @error('option_id') is-invalid @enderror"
                        name="option_id"
                        id="option_id"
                    >
                        <option value="">-- Choisir l'option --</option>
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}" {{ old('option_id') == $option->id ? 'selected' : '' }}>
                                {{ $option->nom }}
                                @if ($option->section)
                                    ({{ $option->section->nom }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('option_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <fieldset class="col-12">
                    <legend class="form-label fw-semibold mb-1">Matières à affecter <span class="text-danger">*</span></legend>
                    <p class="form-text mt-0">Vous pouvez sélectionner plusieurs matières.</p>

                    @if ($matieres->isEmpty())
                        <div class="alert alert-warning mb-0" role="status">
                            Aucune matière active n'est disponible pour une affectation.
                        </div>
                    @else
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-2">
                            @foreach ($matieres as $matiere)
                                <div class="col">
                                    <div class="card h-100">
                                        <div class="card-body p-3">
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="matiere_ids[]"
                                                    id="matiere-{{ $matiere->id }}"
                                                    value="{{ $matiere->id }}"
                                                    {{ in_array($matiere->id, old('matiere_ids', [])) ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label d-block" for="matiere-{{ $matiere->id }}">
                                                    <strong>{{ $matiere->code }}</strong>
                                                    <span class="text-body-secondary">·</span>
                                                    {{ $matiere->nom }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @error('matiere_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </fieldset>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Enregistrer les affectations</button>
                    <a class="btn btn-outline-secondary" href="{{ route('matieres.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </section>

    <section class="mb-4" aria-labelledby="affectations-enregistrees">
        <div class="mb-3">
            <h2 class="h4 mb-1" id="affectations-enregistrees">Affectations déjà enregistrées</h2>
            <p class="text-secondary mb-0">Les matières peuvent être affectées à un niveau ou à une option.</p>
        </div>

        <section class="mb-4" aria-labelledby="matieres-par-niveau">
            <h3 class="h5 mb-3" id="matieres-par-niveau">Matières communes par niveau</h3>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xxl-3 g-3">
                @foreach ($niveaux as $niveau)
                    <div class="col">
                        <article class="card h-100 shadow-sm">
                            <div class="card-header border-0 pt-3 px-3">
                                <h4 class="h6 mb-0">{{ $niveau->nom }}</h4>
                            </div>
                            <ul class="list-group list-group-flush">
                                @forelse ($niveau->matieres as $matiere)
                                    <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <span class="flex-grow-1">
                                            <strong class="font-monospace">{{ $matiere->code }}</strong>
                                            <span class="text-body-secondary">·</span>
                                            {{ $matiere->nom }}
                                        </span>
                                        <form
                                            action="{{ route('affectations_matieres.destroy', [
                                                'type' => 'niveau',
                                                'parent' => $niveau->id,
                                                'matiere' => $matiere->id
                                            ]) }}"
                                            method="POST"
                                            class="m-0"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette affectation ?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                        </form>
                                    </li>
                                @empty
                                    <li class="list-group-item text-secondary">Aucune matière affectée à ce niveau.</li>
                                @endforelse
                            </ul>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>

        <section aria-labelledby="matieres-par-option">
            <h3 class="h5 mb-3" id="matieres-par-option">Matières spécifiques par option</h3>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xxl-3 g-3">
                @foreach ($options as $option)
                    <div class="col">
                        <article class="card h-100 shadow-sm">
                            <div class="card-header border-0 pt-3 px-3">
                                <h4 class="h6 mb-0">
                                    {{ $option->nom }}
                                    @if ($option->section)
                                        <span class="text-body-secondary fw-normal">({{ $option->section->nom }})</span>
                                    @endif
                                </h4>
                            </div>
                            <ul class="list-group list-group-flush">
                                @forelse ($option->matieres as $matiere)
                                    <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <span class="flex-grow-1">
                                            <strong class="font-monospace">{{ $matiere->code }}</strong>
                                            <span class="text-body-secondary">·</span>
                                            {{ $matiere->nom }}
                                        </span>
                                        <form
                                            action="{{ route('affectations_matieres.destroy', [
                                                'type' => 'option',
                                                'parent' => $option->id,
                                                'matiere' => $matiere->id
                                            ]) }}"
                                            method="POST"
                                            class="m-0"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette affectation ?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                        </form>
                                    </li>
                                @empty
                                    <li class="list-group-item text-secondary">Aucune matière affectée à cette option.</li>
                                @endforelse
                            </ul>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    </section>
</div>

<script>
    (() => {
        const typeAffectation = document.getElementById('type_affectation');
        const champNiveau = document.getElementById('champ-niveau');
        const champOption = document.getElementById('champ-option');
        const niveauSelect = document.getElementById('niveau_id');
        const optionSelect = document.getElementById('option_id');

        function afficherChamps() {
            const type = typeAffectation.value;
            const afficherNiveau = type === 'niveau';
            const afficherOption = type === 'option';

            champNiveau.classList.toggle('d-none', !afficherNiveau);
            champOption.classList.toggle('d-none', !afficherOption);
            niveauSelect.required = afficherNiveau;
            optionSelect.required = afficherOption;
        }

        typeAffectation.addEventListener('change', afficherChamps);
        afficherChamps();
    })();
</script>
@endsection
