@extends('layouts.app')

@section('title')
Inscription d'un élève - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Scolarité</p>
        <h1 class="h2 mb-2">Nouvel élève</h1>
        <p class="text-secondary mb-0">Renseignez les informations personnelles, familiales et scolaires.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs signalées.</strong>
        </div>
    @endif

    <form action="{{ route('eleves.store') }}" method="POST" class="card card-body shadow-sm">
        @csrf
        <h2 class="h5 mb-3">Informations de l'élève</h2>
        @include('eleves.partials.form-fields', ['eleve' => null])
        <div class="d-flex flex-wrap gap-2 mt-4">
            <button class="btn btn-primary" type="submit">Enregistrer l'élève</button>
            <a class="btn btn-outline-secondary" href="{{ route('eleves.index') }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
