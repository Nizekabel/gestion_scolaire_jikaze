@extends('layouts.app')

@section('title')
Détails de l'inscription - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Détails de l'inscription annuelle</h2>

    <a class="btn btn-outline-secondary mb-3" href="{{ route('inscriptions.index') }}">
        Retour à la liste des inscriptions
    </a>

    <br><br>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <hr>

    <h3>Informations de l'élève</h3>

    <p>
        <strong>Matricule :</strong>
        {{ $inscription->eleve->matricule }}
    </p>

    <p>
        <strong>Nom complet :</strong>
        {{ $inscription->eleve->nom }}
        {{ $inscription->eleve->postnom }}
        {{ $inscription->eleve->prenom }}
    </p>

    <h3>Informations scolaires</h3>

    <p>
        <strong>Année scolaire :</strong>
        {{ $inscription->anneeScolaire->nom }}
    </p>

    <p>
        <strong>Niveau :</strong>
        {{ $inscription->classe->niveau->nom }}
    </p>

    <p>
        <strong>Option :</strong>
        {{ $inscription->classe->option->nom ?? 'Aucune option' }}
    </p>

    <p>
        <strong>Classe :</strong>
        {{ $inscription->classe->nom }}
    </p>

    <p>
        <strong>Date d'inscription :</strong>
        {{ $inscription->date_inscription->format('d/m/Y') }}
    </p>

    <p>
        <strong>Statut :</strong>

        @if($inscription->statut === 'active')
            <span class="badge text-bg-success">
                Active
            </span>
        @else
            <span class="badge text-bg-danger">
                Annulée
            </span>
        @endif
    </p>

    @if($inscription->statut === 'active')
        <hr>

        <h3>Actions</h3>

        <p>
            <a class="btn btn-primary" href="{{ route('changements_classes.create', $inscription->id) }}">
                Changer de classe
            </a>
        </p>

        <p>
            <a class="btn btn-outline-primary" href="{{ route('certificats_inscriptions.show', $inscription->id) }}">
                Imprimer le certificat d'inscription
            </a>
        </p>
    @endif
@endsection
