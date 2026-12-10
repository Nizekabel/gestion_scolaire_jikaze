@extends('layouts.app')

@section('title')
Nouvelle inscription - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Nouvelle inscription annuelle</h2>

    <a class="btn btn-outline-secondary mb-3" href="{{ route('inscriptions.index') }}">
        Retour à la liste des inscriptions
    </a>

    <br><br>

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!$annee)

        <p class="alert alert-warning" role="status">
            Aucune année scolaire active. Impossible de procéder à une inscription.
        </p>

    @else

        <h3>Informations scolaires</h3>

        <p>
            <strong>Année scolaire :</strong>
            {{ $annee->nom }}
        </p>

        @if($eleves->isEmpty())

            <p>
                Aucun élève actif disponible pour une nouvelle inscription.
            </p>

        @else

            <form
                action="{{ route('inscriptions.store') }}"
                method="POST"
                class="card card-body shadow-sm"
            >
                @csrf

                <h3>Informations de l'élève</h3>

                <label class="form-label" for="eleve_id">Élève :</label>

                <select class="form-select" name="eleve_id" id="eleve_id" required>
                    <option value="">-- Sélectionner un élève --</option>

                    @foreach($eleves as $eleve)
                        <option
                            value="{{ $eleve->id }}"
                            {{ old('eleve_id') == $eleve->id ? 'selected' : '' }}
                        >
                            {{ $eleve->matricule }} -
                            {{ $eleve->nom }}
                            {{ $eleve->postnom }}
                            {{ $eleve->prenom }}
                        </option>
                    @endforeach
                </select>

                <h3>Informations scolaires</h3>

                <label class="form-label" for="classe_id">Classe :</label>

                <select class="form-select" name="classe_id" id="classe_id" required>
                    <option value="">-- Sélectionner une classe --</option>

                    @foreach($classes as $classe)
                        <option
                            value="{{ $classe->id }}"
                            {{ old('classe_id', '') == $classe->id ? 'selected' : '' }}
                        >
                            {{ $classe->niveau->nom }} -

                            @if($classe->option)
                                {{ $classe->option->nom }} -
                            @endif

                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>

                <br><br>

                <label class="form-label" for="date_inscription">Date d'inscription :</label>

                <input
                    class="form-control"
                    type="date"
                    name="date_inscription"
                    id="date_inscription"
                    value="{{ old('date_inscription', date('Y-m-d')) }}"
                    required
                >

                <br><br>

                <button class="btn btn-primary" type="submit">
                    Enregistrer l'inscription
                </button>

            </form>

        @endif

    @endif
@endsection
