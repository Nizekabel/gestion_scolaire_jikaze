@extends('layouts.app')

@section('title')
Détails de la matière - Institut JIKAZE
@endsection

@push('page-styles')
<style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .conteneur {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .sous-titre {
            color: #64748b;
            margin-bottom: 25px;
        }

        .information {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .information strong {
            display: block;
            color: #475569;
            margin-bottom: 7px;
        }

        .information p {
            margin: 0;
            font-size: 16px;
        }

        .actif {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 15px;
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
        }

        .inactif {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 15px;
            background: #fee2e2;
            color: #991b1b;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .bouton {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .retour {
            background: #64748b;
        }

        .modifier {
            background: #d97706;
        }
    </style>
@endpush

@section('content')
<div class="conteneur">

    <h1>Détails de la matière</h1>

    <p class="sous-titre">
        INSTITUT JIKAZE – Gestion des matières scolaires
    </p>

    {{-- Code --}}
    <div class="information">
        <strong>Code de la matière</strong>
        <p>{{ $matiere->code }}</p>
    </div>

    {{-- Nom --}}
    <div class="information">
        <strong>Nom de la matière</strong>
        <p>{{ $matiere->nom }}</p>
    </div>

    {{-- Description --}}
    <div class="information">
        <strong>Description</strong>
        <p>{{ $matiere->description ?: 'Aucune description renseignée.' }}</p>
    </div>

    <div class="information">
        <strong>Mode de calcul des périodes</strong>
        <p>{{ $matiere->conversion_sur_dix ? 'Conversion sur 10' : 'Sans conversion sur 10' }}</p>
    </div>

    {{-- Statut --}}
    <div class="information">
        <strong>Statut</strong>

        @if($matiere->statut)
            <span class="actif">Active</span>
        @else
            <span class="inactif">Inactive</span>
        @endif
    </div>

    {{-- Date de création --}}
    <div class="information">
        <strong>Date d'enregistrement</strong>
        <p>{{ $matiere->created_at->format('d/m/Y à H:i') }}</p>
    </div>

    {{-- Dernière modification --}}
    <div class="information">
        <strong>Dernière modification</strong>
        <p>{{ $matiere->updated_at->format('d/m/Y à H:i') }}</p>
    </div>

    {{-- Boutons --}}
    <div class="actions">

        <a href="{{ route('matieres.index') }}" class="bouton retour">
            Retour à la liste
        </a>

        <a href="{{ route('matieres.edit', $matiere->id) }}"
           class="bouton modifier">
            Modifier cette matière
        </a>

    </div>

</div>
@endsection
