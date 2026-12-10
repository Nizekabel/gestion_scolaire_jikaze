@extends('layouts.app')

@section('title')
Modifier un type de frais - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Modifier un type de frais scolaire</h2>

    <form action="{{ route('types_frais_scolaires.update', $typeFrais) }}" method="POST" class="card card-body shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label" for="nom">Nom du frais :</label>
            <input
                class="form-control"
                type="text"
                id="nom"
                name="nom"
                value="{{ old('nom', $typeFrais->nom) }}"
                required
            >

            @error('nom')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <br>

        <div>
            <label class="form-label" for="description">Description :</label>
            <textarea
                class="form-control"
                id="description"
                name="description"
                rows="4"
                cols="40"
            >{{ old('description', $typeFrais->description) }}</textarea>

            @error('description')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <br>

        <div>
            <label class="form-label" for="statut">Statut :</label>
            <select class="form-select" id="statut" name="statut" required>
                <option value="1" {{ old('statut', $typeFrais->statut ? '1' : '0') == '1' ? 'selected' : '' }}>
                    Actif
                </option>

                <option value="0" {{ old('statut', $typeFrais->statut ? '1' : '0') == '0' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>

            @error('statut')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <br>

        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>

        <a class="btn btn-outline-secondary" href="{{ route('types_frais_scolaires.index') }}">
            Annuler
        </a>
    </form>
@endsection
