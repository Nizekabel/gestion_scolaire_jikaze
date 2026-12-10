<div class="row g-3">
    @foreach ([
        ['nom', 'Nom', 'text', $eleve->nom ?? '', true],
        ['postnom', 'Postnom', 'text', $eleve->postnom ?? '', false],
        ['prenom', 'Prénom', 'text', $eleve->prenom ?? '', true],
        ['date_naissance', 'Date de naissance', 'date', isset($eleve) ? $eleve->date_naissance?->format('Y-m-d') : '', false],
        ['lieu_naissance', 'Lieu de naissance', 'text', $eleve->lieu_naissance ?? '', false],
        ['adresse', 'Adresse', 'text', $eleve->adresse ?? '', false],
        ['telephone', 'Téléphone de l’élève', 'text', $eleve->telephone ?? '', false],
        ['nom_pere', 'Nom du père', 'text', $eleve->nom_pere ?? '', false],
        ['nom_mere', 'Nom de la mère', 'text', $eleve->nom_mere ?? '', false],
        ['telephone_parent', 'Téléphone du parent', 'text', $eleve->telephone_parent ?? '', false],
    ] as [$name, $label, $type, $value, $required])
        <div class="col-12 col-md-6">
            <label class="form-label" for="{{ $name }}">{{ $label }}</label>
            <input
                class="form-control @error($name) is-invalid @enderror"
                type="{{ $type }}"
                name="{{ $name }}"
                id="{{ $name }}"
                value="{{ old($name, $value) }}"
                @if ($required) required @endif
            >
            @error($name)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endforeach

    <div class="col-12 col-md-6">
        <label class="form-label" for="sexe">Sexe</label>
        <select class="form-select @error('sexe') is-invalid @enderror" name="sexe" id="sexe" required>
            <option value="">-- Choisir --</option>
            <option value="M" {{ old('sexe', $eleve->sexe ?? '') === 'M' ? 'selected' : '' }}>Masculin</option>
            <option value="F" {{ old('sexe', $eleve->sexe ?? '') === 'F' ? 'selected' : '' }}>Féminin</option>
        </select>
        @error('sexe')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label" for="classe_id">Classe</label>
        <select class="form-select @error('classe_id') is-invalid @enderror" name="classe_id" id="classe_id" required>
            <option value="">-- Choisir une classe --</option>
            @foreach ($classes as $classe)
                <option value="{{ $classe->id }}" {{ old('classe_id', $eleve->classe_id ?? '') == $classe->id ? 'selected' : '' }}>
                    {{ $classe->niveau->nom }}
                    @if ($classe->option)
                        - {{ $classe->option->nom }}
                    @endif
                    - {{ $classe->nom }}
                </option>
            @endforeach
        </select>
        @error('classe_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
