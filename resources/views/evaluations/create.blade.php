@extends('layouts.app')

@section('title')
Ajouter une évaluation - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Ajouter une évaluation</h1>
            <p class="text-secondary mb-0">Renseignez les informations de l'évaluation à organiser.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('evaluations.index') }}">Retour à la liste</a>
    </div>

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

    @if ($periodes->isEmpty())
        <div class="alert alert-warning" role="alert">
            Aucune période scolaire active n'est disponible.
            Veuillez d'abord <a href="{{ route('periodes_scolaires.index') }}" class="alert-link">configurer une période scolaire</a>.
        </div>
    @else
        <div class="row">
            <div class="col-12 col-xl-9">
                <section class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form
                            action="{{ route('evaluations.store') }}"
                            method="POST"
                        >
                            @csrf

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold" for="periode_scolaire_id">Période scolaire <span class="text-danger">*</span></label>
                                    <select class="form-select" name="periode_scolaire_id" id="periode_scolaire_id" required>
                                        <option value="">-- Choisir une période --</option>
                                        @foreach ($periodes as $periode)
                                            <option
                                                value="{{ $periode->id }}"
                                                data-debut="{{ $periode->date_debut->format('Y-m-d') }}"
                                                data-fin="{{ $periode->date_fin->format('Y-m-d') }}"
                                                {{ old('periode_scolaire_id') == $periode->id ? 'selected' : '' }}
                                            >
                                                {{ $periode->nom }} - {{ $periode->anneeScolaire->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text" id="limites-periode">Sélectionnez une période pour afficher ses dates.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="classe_id">Classe <span class="text-danger">*</span></label>
                                    <select class="form-select" name="classe_id" id="classe_id" required>
                                        <option value="">-- Choisir une classe --</option>
                                        @foreach ($classes as $classe)
                                            <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="matiere_id">Matière <span class="text-danger">*</span></label>
                                    <select class="form-select" name="matiere_id" id="matiere_id" required>
                                        <option value="">-- Choisir une matière --</option>
                                        @foreach ($matieres as $matiere)
                                            <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                                {{ $matiere->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold" for="titre">Titre de l'évaluation <span class="text-danger">*</span></label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        name="titre"
                                        id="titre"
                                        value="{{ old('titre') }}"
                                        placeholder="Ex. : Interrogation sur les fractions"
                                        maxlength="255"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="type">Type d'évaluation <span class="text-danger">*</span></label>
                                    <select class="form-select" name="type" id="type" required>
                                        <option value="">-- Choisir le type --</option>
                                        @foreach (['Interrogation', 'Devoir', 'Examen', 'Autre'] as $type)
                                            <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="date_evaluation">Date de l'évaluation <span class="text-danger">*</span></label>
                                    <input
                                        class="form-control"
                                        type="date"
                                        name="date_evaluation"
                                        id="date_evaluation"
                                        value="{{ old('date_evaluation') }}"
                                        required
                                    >
                                    <div class="form-text">La date doit se trouver dans les limites de la période choisie.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="bareme">Barème <span class="text-danger">*</span></label>
                                    <input
                                        class="form-control"
                                        type="number"
                                        name="bareme"
                                        id="bareme"
                                        value="{{ old('bareme', '20') }}"
                                        min="0.01"
                                        step="0.01"
                                        required
                                    >
                                    <div class="form-text">Exemple : 20 pour une évaluation notée sur 20.</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold" for="coefficient">Coefficient <span class="text-danger">*</span></label>
                                    <input
                                        class="form-control"
                                        type="number"
                                        name="coefficient"
                                        id="coefficient"
                                        value="{{ old('coefficient', '1') }}"
                                        min="0.01"
                                        step="0.01"
                                        required
                                    >
                                    <div class="form-text">Le coefficient est conservé dans l'évaluation; il n'est pas appliqué au calcul du cahier.</div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">Enregistrer l'évaluation</button>
                                <a href="{{ route('evaluations.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    @endif
</div>

<script>
    const periode = document.getElementById('periode_scolaire_id');
    const dateEvaluation = document.getElementById('date_evaluation');
    const limites = document.getElementById('limites-periode');

    if (periode && dateEvaluation && limites) {
        function actualiserLimites() {
            const option = periode.options[periode.selectedIndex];

            if (!option || !option.dataset.debut) {
                dateEvaluation.removeAttribute('min');
                dateEvaluation.removeAttribute('max');
                limites.textContent = 'Sélectionnez une période pour afficher ses dates.';
                return;
            }

            const debut = option.dataset.debut;
            const fin = option.dataset.fin;

            dateEvaluation.min = debut;
            dateEvaluation.max = fin;

            limites.textContent =
                'Dates autorisées : du ' + debut + ' au ' + fin + '.';
        }

        periode.addEventListener('change', actualiserLimites);
        actualiserLimites();
    }
</script>
@endsection
