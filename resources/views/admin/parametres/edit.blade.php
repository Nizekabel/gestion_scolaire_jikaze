@extends('layouts.app')

@section('title')
Paramètres généraux - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Administration</p>
        <h1 class="h2 mb-2">Paramètres généraux</h1>
        <p class="text-secondary mb-0">Configurez les informations de l’établissement et la conservation des sauvegardes.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('settings.update') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    @foreach ($parametres as $parametre)
                        <div class="col-12 {{ $parametre['cle'] === 'backup_retention_days' ? 'col-md-4' : 'col-md-6' }}">
                            <label class="form-label fw-semibold" for="{{ $parametre['cle'] }}">
                                {{ $parametre['label'] }}
                            </label>
                            <input
                                class="form-control"
                                id="{{ $parametre['cle'] }}"
                                name="{{ $parametre['cle'] }}"
                                type="{{ $parametre['type'] === 'integer' ? 'number' : $parametre['type'] }}"
                                value="{{ old($parametre['cle'], $parametre['valeur']) }}"
                                @if ($parametre['type'] === 'integer') min="1" max="3650" @endif
                                @if ($parametre['cle'] === 'nom_etablissement') required @endif
                            >
                            <div class="form-text">{{ $parametre['description'] }}</div>
                        </div>
                    @endforeach
                </div>

                <button class="btn btn-primary mt-4" type="submit">Enregistrer les paramètres</button>
            </form>
        </div>
    </section>
</div>
@endsection
