@extends('layouts.app')

@section('title')
Modifier un tarif - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Modifier un tarif scolaire</h2>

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

    <form action="{{ route('tarifs_frais_scolaires.update', $tarifs_frais_scolaire->id) }}"
          method="POST" class="card card-body shadow-sm">

        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Type de frais scolaire :</label>

            <select class="form-select" name="type_frais_scolaire_id" required>
                @foreach($typesFrais as $type)
                    <option value="{{ $type->id }}"
                        {{ old('type_frais_scolaire_id', $tarifs_frais_scolaire->type_frais_scolaire_id) == $type->id ? 'selected' : '' }}>
                        {{ $type->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Degré / Niveau :</label>

            <select class="form-select" name="niveau_id" required>
                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau->id }}"
                        {{ old('niveau_id', $tarifs_frais_scolaire->niveau_id) == $niveau->id ? 'selected' : '' }}>
                        {{ $niveau->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Année scolaire :</label>

            <select class="form-select" name="annee_scolaire_id" required>
                @foreach($anneesScolaires as $annee)
                    <option value="{{ $annee->id }}"
                        {{ old('annee_scolaire_id', $tarifs_frais_scolaire->annee_scolaire_id) == $annee->id ? 'selected' : '' }}>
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
                   value="{{ old('montant', $tarifs_frais_scolaire->montant) }}"
                   required>
        </div>

        <br>

        <div>
            <label class="form-label">Devise :</label>

            <select class="form-select" name="devise" required>
                <option value="CDF"
                    {{ old('devise', $tarifs_frais_scolaire->devise) == 'CDF' ? 'selected' : '' }}>
                    Franc congolais (CDF)
                </option>

                <option value="USD"
                    {{ old('devise', $tarifs_frais_scolaire->devise) == 'USD' ? 'selected' : '' }}>
                    Dollar américain (USD)
                </option>
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Périodicité :</label>

            <select class="form-select" name="periodicite" required>
                @foreach(['annuelle', 'trimestrielle', 'mensuelle', 'unique'] as $periodicite)
                    <option value="{{ $periodicite }}"
                        {{ old('periodicite', $tarifs_frais_scolaire->periodicite) == $periodicite ? 'selected' : '' }}>
                        {{ ucfirst($periodicite) }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label class="form-label">Référence officielle :</label>

            <textarea class="form-control" name="reference_officielle" rows="3" cols="40">{{ old('reference_officielle', $tarifs_frais_scolaire->reference_officielle) }}</textarea>
        </div>

        <br>

        <div>
            <label class="form-label">Date de la référence officielle :</label>

            <input type="date"
                   class="form-control"
                   name="date_reference"
                   value="{{ old('date_reference', $tarifs_frais_scolaire->date_reference ? $tarifs_frais_scolaire->date_reference->format('Y-m-d') : '') }}">
        </div>

        <br>

        <div>
            <label class="form-label">Statut :</label>

            <select class="form-select" name="statut" required>
                <option value="1"
                    {{ old('statut', (string) $tarifs_frais_scolaire->statut) == '1' ? 'selected' : '' }}>
                    Actif
                </option>

                <option value="0"
                    {{ old('statut', (string) $tarifs_frais_scolaire->statut) == '0' ? 'selected' : '' }}>
                    Inactif
                </option>
            </select>
        </div>

        <br>

        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>

    </form>
@endsection
