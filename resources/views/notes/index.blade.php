@extends('layouts.app')

@section('title')
Saisie des notes - Institut JIKAZE
@endsection

@push('page-styles')
<style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 { color: #243b53; }

        p { color: #555; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2874a6;
            color: white;
        }

        tr:nth-child(even) {
            background: #f4f6f9;
        }

        a {
            display: inline-block;
            padding: 9px 12px;
            background: #2874a6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #d5f5e3;
            color: #196f3d;
        }

        .erreur {
            background: #fce4e4;
            color: #922b21;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
@endpush

@section('content')
<div class="container">

    <h1>Saisie des notes des élèves</h1>

    <p>
        Sélectionnez une évaluation pour afficher les élèves concernés
        et saisir leurs notes.
    </p>

    <form method="GET" action="{{ route('notes.index') }}" class="row g-3 align-items-end mb-4">
        <div class="col-12 col-md-5">
            <label class="form-label fw-semibold" for="classe_id">Classe</label>
            <select class="form-select" name="classe_id" id="classe_id">
                <option value="">Toutes les classes</option>
                @foreach ($classes as $classe)
                    <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-5">
            <label class="form-label fw-semibold" for="matiere_id">Matière</label>
            <select class="form-select" name="matiere_id" id="matiere_id">
                <option value="">Toutes les matières</option>
                @foreach ($matieres as $matiere)
                    <option
                        value="{{ $matiere->id }}"
                        @selected(request('matiere_id') == $matiere->id)
                    >
                        {{ $matiere->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-auto d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
        </div>
    </form>

    @if (session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="message erreur">
            {{ session('error') }}
        </div>
    @endif

    @if ($evaluations->isEmpty())
        <p>Aucune évaluation n'est disponible pour le moment.</p>
    @else

        <table>
            <thead>
                <tr>
                    <th>Évaluation</th>
                    <th>Type</th>
                    <th>Année scolaire</th>
                    <th>Période</th>
                    <th>Classe</th>
                    <th>Matière</th>
                    <th>Date</th>
                    <th>Barème</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($evaluations as $evaluation)
                    <tr>
                        <td>{{ $evaluation->titre }}</td>
                        <td>{{ $evaluation->type }}</td>
                        <td>
                            {{ $evaluation->periodeScolaire->anneeScolaire->nom }}
                        </td>
                        <td>{{ $evaluation->periodeScolaire->nom }}</td>
                        <td>{{ $evaluation->classe->nom }}</td>
                        <td>{{ $evaluation->matiere->nom }}</td>
                        <td>
                            {{ $evaluation->date_evaluation->format('d/m/Y') }}
                        </td>
                        <td>{{ $evaluation->bareme }} points</td>
                        <td>
                            <a href="{{ route('notes.create', ['evaluation_id' => $evaluation->id]) }}">
                                Saisir les notes
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $evaluations->links() }}
        </div>

    @endif

</div>
@endsection
