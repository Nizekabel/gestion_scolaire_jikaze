@extends('layouts.app')

@section('title')
Ajouter un tarif - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Ajouter un tarif de frais scolaire</h2>

    <a class="btn btn-outline-secondary mb-3" href="{{ route('tarifs_frais_scolaires.index') }}">
        Retour à la liste des tarifs
    </a>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul>
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tarifs_frais_scolaires.store') }}" method="POST" class="card card-body shadow-sm">

        @csrf

        <div>
            <label class="form-label">Type de frais scolaire :</label>

            <select class="form-select" name="type_frais_scolaire_id" required>
                <option value="">-- Choisir un type de frais --</option>

                @foreach($typesFrais as $type)
                    <option value="{{ $type->id }}"
                        {{ old('type_frais_scolaire_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Degré / Niveau :</label>

            <select class="form-select" name="niveau_id" required>
                <option value="">-- Choisir un degré / niveau --</option>

                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}"
                        {{ old('niveau_id') == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Année scolaire :</label>

            <select class="form-select" name="annee_scolaire_id" required>
                <option value="">-- Choisir une année scolaire --</option>

                @foreach($anneesScolaires as $annee)
                    <option value="{{ $annee->id }}"
                        {{ old('annee_scolaire_id') == $annee->id ? 'selected' : '' }}>
                        {{ $annee->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Montant :</label>
            <input type="number"
                   class="form-control"
                   name="montant"
                   step="0.01"
                   min="0.01"
                   value="{{ old('montant') }}"
                   required>
        </div>

        <br>

        <div>
            <label class="form-label">Devise :</label>

            <select class="form-select" name="devise" required>
                <option value="CDF" {{ old('devise', 'CDF') == 'CDF' ? 'selected' : '' }}>
                    Franc congolais (CDF)
                </option>

                <option value="USD" {{ old('devise') == 'USD' ? 'selected' : '' }}>
                    Dollar américain (USD)
                </option>
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Périodicité :</label>

            <select class="form-select" name="periodicite" required>
                <option value="annuelle" {{ old('periodicite', 'annuelle') == 'annuelle' ? 'selected' : '' }}>
                    Annuelle
                </option>

                <option value="trimestrielle" {{ old('periodicite') == 'trimestrielle' ? 'selected' : '' }}>
                    Trimestrielle
                </option>

                <option value="mensuelle" {{ old('periodicite') == 'mensuelle' ? 'selected' : '' }}>
                    Mensuelle
                </option>

                <option value="unique" {{ old('periodicite') == 'unique' ? 'selected' : '' }}>
                    Paiement unique
                </option>
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Référence officielle autorisant le tarif :</label>

            <textarea class="form-control" name="reference_officielle" rows="3" cols="40">{{ old('reference_officielle') }}</textarea>
        </div>

        <br>

        <div>
            <label class="form-label">Date de la référence officielle :</label>

            <input type="date"
                   class="form-control"
                   name="date_reference"
                   value="{{ old('date_reference') }}">
        </div>

        <br>

        <div>
            <label class="form-label">Statut :</label>

            <select class="form-select" name="statut" required>
                <option value="1" {{ old('statut', '1') == '1' ? 'selected' : '' }}>
                    Actif
                </option>

                <option value="0" {{ old('statut') == '0' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>
        </div>

        <br>

        <button class="btn btn-primary" type="submit">Enregistrer le tarif</button>

    </form>
@endsection
