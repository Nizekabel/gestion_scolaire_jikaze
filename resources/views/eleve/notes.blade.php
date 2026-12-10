@extends('layouts.app')

@section('title')
Mes notes - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace élève</p>
        <h1 class="h2 mb-2">Mes notes</h1>
        <p class="text-secondary mb-0">
            {{ $inscription?->anneeScolaire->nom ?? 'Aucune année active' }}
            — {{ $inscription?->classe->nom ?? 'Aucune inscription active' }}
        </p>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Matière</th>
                            <th scope="col">Période</th>
                            <th scope="col">Évaluation</th>
                            <th scope="col">Barème</th>
                            <th scope="col">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notes as $note)
                            <tr>
                                <th scope="row">{{ $note->evaluation->matiere->nom }}</th>
                                <td>{{ $note->evaluation->periodeScolaire->nom }}</td>
                                <td>{{ $note->evaluation->titre }}</td>
                                <td>{{ number_format((float) $note->evaluation->bareme, 2, ',', ' ') }}</td>
                                <td>{{ number_format((float) $note->note, 2, ',', ' ') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="5">
                                    Aucune note disponible pour l’année scolaire active.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
