@extends('layouts.app')

@section('title')
Détails du type de frais - Institut JIKAZE
@endsection

@section('content')
    <h1>Institut JIKAZE</h1>
    <h2>Détails du type de frais scolaire</h2>

    <p>
        <strong>Nom du frais :</strong>
        {{ $typeFrais->nom }}
    </p>

    <p>
        <strong>Description :</strong>
        {{ $typeFrais->description ?? 'Aucune description' }}
    </p>

    <p>
        <strong>Statut :</strong>
        {{ $typeFrais->statut ? 'Actif' : 'Inactif' }}
    </p>

    <p>
        <strong>Date de création :</strong>
        {{ $typeFrais->created_at->format('d/m/Y H:i') }}
    </p>

    <p>
        <strong>Dernière modification :</strong>
        {{ $typeFrais->updated_at->format('d/m/Y H:i') }}
    </p>

    <br>

    <a href="{{ route('types_frais_scolaires.index') }}">
        Retour à la liste
    </a>

    |

    <a href="{{ route('types_frais_scolaires.edit', $typeFrais) }}">
        Modifier
    </a>
@endsection
