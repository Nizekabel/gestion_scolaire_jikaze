@extends('layouts.app')

@section('title')
Espace enseignant - Institut JIKAZE
@endsection

@section('content')
<div class="container-fluid py-2">
    <div class="mb-4">
        <p class="text-uppercase small fw-bold text-primary mb-1">Espace enseignant</p>
        <h1 class="h2 mb-2">Mes enseignements</h1>
        <p class="text-secondary mb-0">Vous ne pouvez accéder qu’aux classes et matières qui vous sont affectées.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Classes affectées</div>
                    <div class="fs-2 fw-bold">{{ $classesCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-secondary">Matières affectées</div>
                    <div class="fs-2 fw-bold">{{ $matieresCount }}</div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="small text-secondary">Élèves concernés</div>
                            <div class="fs-2 fw-bold">{{ $elevesCount }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="small text-secondary">Progression des notes</div>
                            <div class="fs-2 fw-bold">{{ number_format($progression, 1, ',', ' ') }} %</div>
                            <div class="small text-secondary">{{ $saisis }} / {{ $attendus }} notes</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-12 col-xl-7">
                    <section class="card border-0 shadow-sm h-100" aria-labelledby="evaluations-enseignant">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h2 class="h5 mb-0" id="evaluations-enseignant">Évaluations et saisies</h2>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-0">
                                <dt class="col-7">Évaluations programmées</dt>
                                <dd class="col-5 text-end">{{ $evaluationsProgrammees }}</dd>
                                <dt class="col-7">Évaluations avec notes manquantes</dt>
                                <dd class="col-5 text-end">{{ $evaluationsEnAttente }}</dd>
                            </dl>
                        </div>
                    </section>
                </div>

                <div class="col-12 col-xl-5">
                    <section class="card border-0 shadow-sm h-100" aria-labelledby="notifications-enseignant">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h2 class="h5 mb-0" id="notifications-enseignant">Notifications pédagogiques</h2>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse ($notifications as $notification)
                                <div class="list-group-item">
                                    <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                                    <div class="small text-secondary">{{ $notification->data['message'] ?? '' }}</div>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-secondary py-4">Aucune notification.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            <section class="card border-0 shadow-sm mb-4" aria-labelledby="dernieres-saisies">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h2 class="h5 mb-0" id="dernieres-saisies">Dernières saisies de notes</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Élève</th>
                                    <th scope="col">Classe</th>
                                    <th scope="col">Matière</th>
                                    <th scope="col">Évaluation</th>
                                    <th scope="col">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dernieresSaisies as $note)
                                    <tr>
                                        <th scope="row">{{ trim($note->inscription->eleve->nom.' '.$note->inscription->eleve->prenom) }}</th>
                                        <td>{{ $note->evaluation->classe->nom }}</td>
                                        <td>{{ $note->evaluation->matiere->nom }}</td>
                                        <td>{{ $note->evaluation->titre }}</td>
                                        <td>{{ number_format((float) $note->note, 2, ',', ' ') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center text-secondary py-4" colspan="5">Aucune note saisie.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h2 class="h5 mb-0">Mes affectations</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Classe</th>
                            <th scope="col">Matière</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($affectations as $affectation)
                            <tr>
                                <th scope="row">{{ $affectation->classe->nom }}</th>
                                <td>{{ $affectation->matiere->nom }}</td>
                                <td>
                                    @if ($anneeActive)
                                        <a
                                            class="btn btn-sm btn-outline-primary"
                                            href="{{ route('cahiers_cotes.show', [
                                                $anneeActive,
                                                $affectation->classe,
                                                $affectation->matiere,
                                            ]) }}"
                                        >
                                            Ouvrir le cahier
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-center text-secondary py-4" colspan="3">
                                    Aucune affectation enregistrée.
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
