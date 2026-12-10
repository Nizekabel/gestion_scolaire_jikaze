@extends('layouts.app')

@section('title')
Ajouter une matière - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Pédagogie</p>
            <h1 class="h2 mb-2">Ajouter une matière</h1>
            <p class="text-secondary mb-0">Configurez la matière et son mode de calcul des périodes.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('matieres.index') }}">Retour à la liste</a>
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
        <div class="col-12 col-xl-8">
            <section class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('matieres.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="code">Code de la matière <span class="text-danger">*</span></label>
                            <input
                                class="form-control @error('code') is-invalid @enderror"
                                type="text"
                                id="code"
                                name="code"
                                value="{{ old('code') }}"
                                placeholder="Exemple : MATH"
                                maxlength="30"
                                required
                            >
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="nom">Nom de la matière <span class="text-danger">*</span></label>
                            <input
                                class="form-control @error('nom') is-invalid @enderror"
                                type="text"
                                id="nom"
                                name="nom"
                                value="{{ old('nom') }}"
                                placeholder="Exemple : Mathématiques"
                                maxlength="255"
                                required
                            >
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="description">Description <span class="text-secondary fw-normal">(facultative)</span></label>
                            <textarea
                                class="form-control @error('description') is-invalid @enderror"
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Donnez une brève description de la matière..."
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="conversion_sur_dix">Mode de calcul des périodes</label>
                            <select
                                class="form-select @error('conversion_sur_dix') is-invalid @enderror"
                                id="conversion_sur_dix"
                                name="conversion_sur_dix"
                                required
                            >
                                <option value="0" {{ old('conversion_sur_dix', '0') === '0' ? 'selected' : '' }}>
                                    Sans conversion sur 10
                                </option>
                                <option value="1" {{ old('conversion_sur_dix') === '1' ? 'selected' : '' }}>
                                    Convertir le résultat de chaque période sur 10
                                </option>
                            </select>
                            <div class="form-text">Les coefficients des évaluations ne sont pas utilisés dans le cahier de côtes.</div>
                            @error('conversion_sur_dix')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-primary" type="submit">Enregistrer la matière</button>
                            <a class="btn btn-outline-secondary" href="{{ route('matieres.index') }}">Annuler</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
