@extends('layouts.app')

@section('title')
Ajouter une classe - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
            <h1 class="h2 mb-0">Ajouter une classe</h1>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('classes.index') }}">Retour à la liste</a>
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
                    <form action="{{ route('classes.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="niveau_id">Niveau</label>
                            <select class="form-select" name="niveau_id" id="niveau_id" required>
                                <option value="">-- Sélectionner un niveau --</option>
                                @foreach ($niveaux as $niveau)
                                    <option value="{{ $niveau->id }}" {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                        {{ $niveau->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="option_id">Option</label>
                            <select class="form-select" name="option_id" id="option_id">
                                <option value="">Aucune option</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option->id }}" {{ old('option_id') == $option->id ? 'selected' : '' }}>
                                        {{ $option->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="nom">Nom de la classe</label>
                            <input
                                class="form-control"
                                type="text"
                                name="nom"
                                id="nom"
                                value="{{ old('nom') }}"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="description">Description</label>
                            <textarea
                                class="form-control"
                                name="description"
                                id="description"
                                rows="4"
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-primary" type="submit">Enregistrer la classe</button>
                            <a class="btn btn-outline-secondary" href="{{ route('classes.index') }}">Annuler</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
