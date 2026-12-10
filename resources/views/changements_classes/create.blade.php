@extends('layouts.app')

@section('title')
Changement de classe - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Changement de classe</h2>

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

    <p>
        <strong>Année scolaire :</strong>
        {{ $inscription->anneeScolaire->nom }}
    </p>

    <p>
        <strong>Classe actuelle :</strong>
        {{ $inscription->classe->niveau->nom }}

        @if($inscription->classe->option)
            - {{ $inscription->classe->option->nom }}
        @endif

        - {{ $inscription->classe->nom }}
    </p>

    <hr>

    <h3>Formulaire de changement</h3>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('changements_classes.store', $inscription->id) }}"
          method="POST" class="card card-body shadow-sm">

        @csrf

        <div>
            <label class="form-label" for="nouvelle_classe_id">Nouvelle classe :</label>

            <select class="form-select" name="nouvelle_classe_id" id="nouvelle_classe_id" required>
                <option value="">-- Choisir une classe --</option>

                @foreach ($classes as $classe)
                    <option value="{{ $classe->id }}"
                        {{ old('nouvelle_classe_id') == $classe->id ? 'selected' : '' }}>

                        {{ $classe->niveau->nom }}

                        @if($classe->option)
                            - {{ $classe->option->nom }}
                        @endif

                        - {{ $classe->nom }}

                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label" for="date_changement">Date du changement :</label>
            <input
                class="form-control"
                type="date"
                name="date_changement"
                id="date_changement"
                value="{{ old('date_changement', date('Y-m-d')) }}"
                max="{{ date('Y-m-d') }}"
                required
            >
        </div>

        <br>

        <div>
            <label class="form-label" for="motif">Motif du changement :</label>
            <textarea
                class="form-control"
                name="motif"
                id="motif"
                rows="4"
                cols="40"
            >{{ old('motif') }}</textarea>
        </div>

        <br>

        <button class="btn btn-primary" type="submit">Enregistrer le changement</button>

        <a class="btn btn-outline-secondary" href="{{ route('inscriptions.show', $inscription->id) }}">
            Annuler
        </a>

    </form>
@endsection
