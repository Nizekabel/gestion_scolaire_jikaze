@php
    $user = $user ?? null;
@endphp

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold" for="name">Nom complet</label>
                    <input
                        class="form-control @error('name') is-invalid @enderror"
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user?->name) }}"
                        maxlength="255"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold" for="username">Nom d’utilisateur</label>
                    <input
                        class="form-control @error('username') is-invalid @enderror"
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $user?->username) }}"
                        maxlength="255"
                    >
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold" for="email">Adresse e-mail</label>
                    <input
                        class="form-control @error('email') is-invalid @enderror"
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user?->email) }}"
                        maxlength="255"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold" for="role">Rôle</label>
                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                        @foreach ($roles as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected((string) old('role', $user?->role->value) === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold" for="eleve_id">
                        Élève associé <span class="text-secondary fw-normal">(obligatoire pour le rôle Élève)</span>
                    </label>
                    <select
                        class="form-select @error('eleve_id') is-invalid @enderror"
                        id="eleve_id"
                        name="eleve_id"
                    >
                        <option value="">Aucun élève associé</option>
                        @foreach ($eleves as $eleve)
                            <option
                                value="{{ $eleve->id }}"
                                @selected((string) old('eleve_id', $user?->eleve_id) === (string) $eleve->id)
                            >
                                {{ $eleve->matricule }} — {{ trim($eleve->nom.' '.$eleve->postnom.' '.$eleve->prenom) }}
                            </option>
                        @endforeach
                    </select>
                    @error('eleve_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if ($user === null)
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold" for="password">Mot de passe</label>
                        <input
                            class="form-control @error('password') is-invalid @enderror"
                            type="password"
                            id="password"
                            name="password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold" for="password_confirmation">Confirmation</label>
                        <input
                            class="form-control"
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                @endif

                <div class="col-12">
                    <label class="form-label fw-semibold" for="is_active">Statut du compte</label>
                    <select
                        class="form-select @error('is_active') is-invalid @enderror"
                        id="is_active"
                        name="is_active"
                        required
                    >
                        <option value="1" @selected((string) old('is_active', (int) ($user?->is_active ?? true)) === '1')>
                            Actif
                        </option>
                        <option value="0" @selected((string) old('is_active', (int) ($user?->is_active ?? true)) === '0')>
                            Inactif
                        </option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Annuler</a>
            </div>
        </form>
    </section>
</div>
