@extends('layouts.app')

@section('title')
Modifier une année scolaire - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
            <h1 class="h2 mb-0">Modifier une année scolaire</h1>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('annees_scolaires.index') }}">Retour à la liste</a>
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
                    <form action="{{ route('annees_scolaires.update', $annee->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="nom">Année scolaire</label>
                            <input
                                class="form-control"
                                type="text"
                                id="nom"
                                name="nom"
                                value="{{ old('nom', $annee->nom) }}"
                                required
                            >
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="date_debut">Date de début</label>
                                <input
                                    class="form-control"
                                    type="date"
                                    id="date_debut"
                                    name="date_debut"
                                    value="{{ old('date_debut', $annee->date_debut->format('Y-m-d')) }}"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="date_fin">Date de fin</label>
                                <input
                                    class="form-control"
                                    type="date"
                                    id="date_fin"
                                    name="date_fin"
                                    value="{{ old('date_fin', $annee->date_fin->format('Y-m-d')) }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
                            <a class="btn btn-outline-secondary" href="{{ route('annees_scolaires.index') }}">Annuler</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
