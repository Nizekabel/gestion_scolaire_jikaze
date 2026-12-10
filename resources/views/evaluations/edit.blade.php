@extends('layouts.app')

@section('title')
Modifier une évaluation - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-0">Modifier une évaluation</h1>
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

    <div class="row">
        <div class="col-12 col-xl-9">
            <section class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('evaluations.update', $evaluation) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="periode_scolaire_id">Période scolaire</label>
                                <select class="form-select" name="periode_scolaire_id" id="periode_scolaire_id" required>
                                    <option value="">Sélectionner une période</option>
                                    @foreach ($periodes as $periode)
                                        <option
                                            value="{{ $periode->id }}"
                                            data-debut="{{ $periode->date_debut->format('Y-m-d') }}"
                                            data-fin="{{ $periode->date_fin->format('Y-m-d') }}"
                                            {{ old('periode_scolaire_id', $evaluation->periode_scolaire_id) == $periode->id ? 'selected' : '' }}
                                        >
                                            {{ $periode->nom }} - {{ $periode->anneeScolaire->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="classe_id">Classe</label>
                                <select class="form-select" name="classe_id" id="classe_id" required>
                                    <option value="">Sélectionner une classe</option>
                                    @foreach ($classes as $classe)
                                        <option value="{{ $classe->id }}" {{ old('classe_id', $evaluation->classe_id) == $classe->id ? 'selected' : '' }}>
                                            {{ $classe->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="matiere_id">Matière</label>
                                <select class="form-select" name="matiere_id" id="matiere_id" required>
                                    <option value="">Sélectionner une matière</option>
                                    @foreach ($matieres as $matiere)
                                        <option value="{{ $matiere->id }}" {{ old('matiere_id', $evaluation->matiere_id) == $matiere->id ? 'selected' : '' }}>
                                            {{ $matiere->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold" for="titre">Titre de l'évaluation</label>
                                <input
                                    class="form-control"
                                    type="text"
                                    name="titre"
                                    id="titre"
                                    value="{{ old('titre', $evaluation->titre) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="type">Type d'évaluation</label>
                                <select class="form-select" name="type" id="type" required>
                                    @foreach (['Interrogation', 'Devoir', 'Examen', 'Autre'] as $type)
                                        <option value="{{ $type }}" {{ old('type', $evaluation->type) == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="date_evaluation">Date de l'évaluation</label>
                                <input
                                    class="form-control"
                                    type="date"
                                    name="date_evaluation"
                                    id="date_evaluation"
                                    value="{{ old('date_evaluation', $evaluation->date_evaluation->format('Y-m-d')) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="bareme">Barème (points)</label>
                                <input
                                    class="form-control"
                                    type="number"
                                    name="bareme"
                                    id="bareme"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('bareme', $evaluation->bareme) }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="coefficient">Coefficient</label>
                                <input
                                    class="form-control"
                                    type="number"
                                    name="coefficient"
                                    id="coefficient"
                                    min="0.01"
                                    step="0.01"
                                    value="{{ old('coefficient', $evaluation->coefficient) }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            <a href="{{ route('evaluations.index') }}" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    const periodeSelect = document.getElementById('periode_scolaire_id');
    const dateInput = document.getElementById('date_evaluation');

    function actualiserLimitesDate() {
        const option = periodeSelect.options[periodeSelect.selectedIndex];

        if (option && option.dataset.debut && option.dataset.fin) {
            dateInput.min = option.dataset.debut;
            dateInput.max = option.dataset.fin;
        }
    }

    periodeSelect.addEventListener('change', actualiserLimitesDate);
    actualiserLimitesDate();
</script>
@endsection
