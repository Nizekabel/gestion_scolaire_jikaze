@extends('layouts.app')

@section('title')
Ajouter un utilisateur - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-primary mb-1">Administration</p>
            <h1 class="h2 mb-2">Ajouter un utilisateur</h1>
            <p class="text-secondary mb-0">Créez un compte avec le rôle adapté à ses responsabilités.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Retour à la liste</a>
    </div>

    @include('admin.users.partials.form', [
        'action' => route('users.store'),
        'method' => 'POST',
        'submitLabel' => 'Créer le compte',
    ])
</div>
@endsection
