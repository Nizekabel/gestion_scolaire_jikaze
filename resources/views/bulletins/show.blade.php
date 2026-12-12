@extends('layouts.app')

@section('title', 'Bulletin scolaire — '.$bulletin['nomComplet'])

@push('page-styles')
    <link href="{{ asset('css/bulletin.css') }}?v={{ filemtime(public_path('css/bulletin.css')) }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 bulletin-page">
    <div class="bulletin-actions d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a
            class="btn btn-outline-secondary"
            href="{{ auth()->user()?->hasRole(\App\UserRole::Student)
                ? route('eleve.dashboard')
                : route('bulletins.index', ['annee_scolaire_id' => $annee->id, 'classe_id' => $classe->id]) }}"
        >
            {{ auth()->user()?->hasRole(\App\UserRole::Student) ? 'Retour à mon espace' : 'Retour à la liste' }}
        </a>
        <button class="btn btn-primary" type="button" onclick="window.print()">
            Imprimer le bulletin (A4 portrait)
        </button>
    </div>

    @if (! $bulletin['totalAnnuel']['aEvaluations'])
        <div class="alert alert-info py-2 mb-3 bulletin-screen-alert" role="status">
            Aucune évaluation active n’est enregistrée pour cette classe et ces matières.
        </div>
    @elseif (! $bulletin['totalAnnuel']['complet'])
        <div class="alert alert-warning py-2 mb-3 bulletin-screen-alert" role="status">
            Des notes restent à saisir pour certaines évaluations actives. Les notes manquantes restent vides et ne sont pas considérées comme des zéros.
        </div>
    @else
        <div class="alert alert-success py-2 mb-3 bulletin-screen-alert" role="status">
            Les notes des évaluations actives enregistrées sont complètes. Les résultats restent cumulatifs et évolueront avec les prochaines évaluations.
        </div>
    @endif

    <article class="bulletin-sheet card border-0 shadow-sm">
        <div class="card-body p-3 p-lg-4">
            <header class="bulletin-heading mb-2">
                <div class="bulletin-official-heading">
                    <div class="bulletin-flag">
                        <img
                            class="bulletin-flag-image"
                            src="{{ asset('images/drapeau-rdc.svg') }}"
                            alt="Drapeau de la République démocratique du Congo"
                        >
                    </div>
                    <div class="bulletin-official-copy text-center">
                        <p class="bulletin-administrative-line">RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</p>
                        <p class="bulletin-administrative-line">MINISTÈRE DE L'ÉDUCATION NATIONALE ET NOUVELLE CITOYENNETÉ</p>
                        <p class="bulletin-administrative-line">PROVINCE ÉDUCATIONNELLE DU NORD-KIVU</p>
                        <p class="bulletin-subdivision">SOUS-DIVISION : ____________________</p>
                        <p class="bulletin-school-name">INSTITUT JIKAZE</p>
                        <p class="bulletin-school-level">ENSEIGNEMENT SECONDAIRE</p>
                        <p class="bulletin-school-location">Kiwanja – Quartier Buturande</p>
                        <h1 class="bulletin-title">BULLETIN SCOLAIRE</h1>
                        <p class="bulletin-school-year">
                            Année scolaire : {{ $annee->nom }} — Classe : {{ $classe->nom }}
                        </p>
                    </div>
                    <div class="bulletin-seal-space" aria-label="Espace réservé au sceau officiel">
                        @if ($avatarUrl = $inscription->eleve->user?->avatarUrl())
                            <img
                                class="bulletin-student-photo"
                                src="{{ $avatarUrl }}"
                                alt="Photo de {{ $bulletin['nomComplet'] }}"
                            >
                        @else
                            Espace réservé au sceau
                        @endif
                    </div>
                </div>
            </header>

            <section class="bulletin-identity mb-3" aria-labelledby="identite-eleve">
                <h2 class="h6 text-uppercase fw-bold mb-2" id="identite-eleve">Identification de l’élève</h2>
                <div class="row g-2">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <span class="bulletin-label">Nom complet</span>
                        <span>{{ $bulletin['nomComplet'] ?: '—' }}</span>
                    </div>
                    <div class="col-6 col-lg-3">
                        <span class="bulletin-label">Matricule</span>
                        <span>{{ $inscription->eleve->matricule ?: '—' }}</span>
                    </div>
                    <div class="col-6 col-lg-3">
                        <span class="bulletin-label">Sexe</span>
                        <span>
                            @if ($inscription->eleve->sexe === 'F')
                                Féminin
                            @elseif ($inscription->eleve->sexe === 'M')
                                Masculin
                            @else
                                —
                            @endif
                        </span>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <span class="bulletin-label">Date et lieu de naissance</span>
                        <span>
                            {{ $inscription->eleve->date_naissance?->format('d/m/Y') ?? '—' }}
                            @if ($inscription->eleve->lieu_naissance)
                                — {{ $inscription->eleve->lieu_naissance }}
                            @endif
                        </span>
                    </div>
                    <div class="col-6 col-lg-3">
                        <span class="bulletin-label">Niveau</span>
                        <span>{{ $classe->niveau?->nom ?? '—' }}</span>
                    </div>
                    <div class="col-6 col-lg-3">
                        <span class="bulletin-label">Classe</span>
                        <span>{{ $classe->nom }}</span>
                    </div>
                    <div class="col-6 col-lg-3">
                        <span class="bulletin-label">Option</span>
                        <span>{{ $classe->option?->nom ?? '—' }}</span>
                    </div>
                    <div class="col-6 col-lg-3">
                        <span class="bulletin-label">Section</span>
                        <span>{{ $classe->option?->section?->nom ?? '—' }}</span>
                    </div>
                </div>
            </section>

            <section class="row g-2 mb-3" aria-label="Résumé des résultats">
                <div class="col-12 col-md-4">
                    <div class="card h-100 bulletin-summary">
                        <div class="card-body py-2">
                            <span class="bulletin-label">Total annuel cumulé</span>
                            <strong class="d-block">
                                @include('bulletins.partials.total', ['total' => $bulletin['totalAnnuel']])
                            </strong>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card h-100 bulletin-summary">
                        <div class="card-body py-2">
                            <span class="bulletin-label">Pourcentage cumulé</span>
                            <strong class="d-block">
                                @if ($bulletin['pourcentageAnnuel'] === null)
                                    —
                                @else
                                    {{ number_format($bulletin['pourcentageAnnuel'], 2, ',', ' ') }} %
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card h-100 bulletin-summary">
                        <div class="card-body py-2">
                            <span class="bulletin-label">Rang dans la classe</span>
                            <strong class="d-block">
                                {{ $bulletin['rang'] === null ? '—' : $bulletin['rang'].' / '.$effectif }}
                            </strong>
                        </div>
                    </div>
                </div>
            </section>

            <section aria-labelledby="resultats-scolaires">
                <h2 class="h6 text-uppercase fw-bold mb-2" id="resultats-scolaires">Résultats par matière</h2>
                <div class="table-responsive bulletin-table-wrap">
                    <table class="table table-bordered table-sm align-middle mb-0 bulletin-results">
                        <thead class="table-light text-center">
                            <tr>
                                <th scope="col" rowspan="2" class="align-middle text-start">Branches / matières</th>
                                <th scope="colgroup" colspan="4">Premier semestre</th>
                                <th scope="colgroup" colspan="4">Deuxième semestre</th>
                                <th scope="col" rowspan="2" class="align-middle">Total annuel</th>
                                <th scope="col" rowspan="2" class="align-middle">%</th>
                            </tr>
                            <tr>
                                <th scope="col">Période I</th>
                                <th scope="col">Période II</th>
                                <th scope="col">Examen S1</th>
                                <th scope="col">Total S1</th>
                                <th scope="col">Période III</th>
                                <th scope="col">Période IV</th>
                                <th scope="col">Examen S2</th>
                                <th scope="col">Total S2</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $maximaPrecedents = null;
                            @endphp
                            @forelse ($bulletin['matieres'] as $resultat)
                                @php
                                    $maximaCourants = [
                                        $resultat['totauxPeriode'][1]['maximum'],
                                        $resultat['totauxPeriode'][2]['maximum'],
                                        $resultat['totauxExamen'][1]['maximum'],
                                        $resultat['totauxSemestre'][1]['maximum'],
                                        $resultat['totauxPeriode'][3]['maximum'],
                                        $resultat['totauxPeriode'][4]['maximum'],
                                        $resultat['totauxExamen'][2]['maximum'],
                                        $resultat['totauxSemestre'][2]['maximum'],
                                        $resultat['totalAnnuel']['maximum'],
                                    ];
                                @endphp
                                @if ($maximaCourants !== $maximaPrecedents)
                                    <tr class="bulletin-maximum-row">
                                        <th scope="row">MAXIMA</th>
                                        @foreach ([
                                            $resultat['totauxPeriode'][1]['maximum'],
                                            $resultat['totauxPeriode'][2]['maximum'],
                                            $resultat['totauxExamen'][1]['maximum'],
                                            $resultat['totauxSemestre'][1]['maximum'],
                                            $resultat['totauxPeriode'][3]['maximum'],
                                            $resultat['totauxPeriode'][4]['maximum'],
                                            $resultat['totauxExamen'][2]['maximum'],
                                            $resultat['totauxSemestre'][2]['maximum'],
                                            $resultat['totalAnnuel']['maximum'],
                                        ] as $maximum)
                                            <th scope="col">
                                                @include('bulletins.partials.maximum', ['maximum' => $maximum])
                                            </th>
                                        @endforeach
                                        <th scope="col">—</th>
                                    </tr>
                                    @php
                                        $maximaPrecedents = $maximaCourants;
                                    @endphp
                                @endif
                                <tr>
                                    <th scope="row" class="fw-semibold">
                                        {{ $resultat['matiere']->nom }}
                                        @if ($resultat['matiere']->conversion_sur_dix)
                                            <small class="d-block fw-normal text-secondary">Conversion sur 10</small>
                                        @endif
                                    </th>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxPeriode'][1]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxPeriode'][2]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxExamen'][1]])
                                    </td>
                                    <td class="text-center bulletin-total">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxSemestre'][1]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxPeriode'][3]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxPeriode'][4]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxExamen'][2]])
                                    </td>
                                    <td class="text-center bulletin-total">
                                        @include('bulletins.partials.total', ['total' => $resultat['totauxSemestre'][2]])
                                    </td>
                                    <td class="text-center bulletin-total">
                                        @include('bulletins.partials.total', ['total' => $resultat['totalAnnuel']])
                                    </td>
                                    <td class="text-center">
                                        @if ($resultat['totalAnnuel']['valeur'] === null || $resultat['totalAnnuel']['maximum'] === null || $resultat['totalAnnuel']['maximum'] <= 0)
                                            —
                                        @else
                                            {{ number_format(($resultat['totalAnnuel']['valeur'] / $resultat['totalAnnuel']['maximum']) * 100, 2, ',', ' ') }} %
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-secondary py-4">
                                        Aucune matière n’est affectée à ce niveau ou à cette option.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($bulletin['matieres']->isNotEmpty())
                            <tfoot class="table-group-divider">
                                <tr class="bulletin-total-row">
                                    <th scope="row">Total général — toutes matières</th>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxPeriode'][1]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxPeriode'][2]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxExamen'][1]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxSemestre'][1]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxPeriode'][3]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxPeriode'][4]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxExamen'][2]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totauxSemestre'][2]])
                                    </td>
                                    <td class="text-center">
                                        @include('bulletins.partials.total', ['total' => $bulletin['totalAnnuel']])
                                    </td>
                                    <td class="text-center">
                                        @if ($bulletin['pourcentageAnnuel'] === null)
                                            —
                                        @else
                                            {{ number_format($bulletin['pourcentageAnnuel'], 2, ',', ' ') }} %
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </section>

            <div class="bulletin-lower">
                <section class="bulletin-general mt-2" aria-labelledby="resultats-generaux">
                    <h2 class="h6 text-uppercase fw-bold mb-1" id="resultats-generaux">Résultats généraux</h2>
                    <table class="table table-bordered table-sm mb-1 bulletin-general-table">
                        <tbody>
                            <tr>
                                <th scope="row">Maxima généraux</th>
                                <td>
                                    {{ $bulletin['totalAnnuel']['maximum'] === null
                                        ? 'Non renseigné'
                                        : number_format($bulletin['totalAnnuel']['maximum'], 2, ',', ' ').' points' }}
                                </td>
                                <th scope="row">Totaux des points obtenus</th>
                                <td>
                                    {{ $bulletin['totalAnnuel']['valeur'] === null
                                        ? 'Non renseigné'
                                        : number_format($bulletin['totalAnnuel']['valeur'], 2, ',', ' ').' points' }}
                                </td>
                                <th scope="row">Pourcentage général</th>
                                <td>
                                    {{ $bulletin['pourcentageAnnuel'] === null
                                        ? 'Non renseigné'
                                        : number_format($bulletin['pourcentageAnnuel'], 2, ',', ' ').' %' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Place dans la classe / effectif total</th>
                                <td>{{ $bulletin['rang'] ?? '—' }} / {{ $effectif }}</td>
                                <th scope="row">Application</th>
                                <td>Non renseignée dans l’application</td>
                                <th scope="row">Conduite</th>
                                <td>Non renseignée dans l’application</td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <section class="bulletin-decision mt-2" aria-labelledby="decision-conseil">
                    <h2 class="h6 text-uppercase fw-bold mb-1" id="decision-conseil">Décision du conseil de classe</h2>
                    <p class="small mb-1 bulletin-decision-status">
                        Aucune décision n’est enregistrée et validée dans les données disponibles.
                    </p>
                    <div class="row g-1 bulletin-decision-options">
                        <div class="col-6">
                            <span class="bulletin-decision-box" aria-hidden="true"></span>
                            Passe dans la classe supérieure
                        </div>
                        <div class="col-6">
                            <span class="bulletin-decision-box" aria-hidden="true"></span>
                            Double la classe
                        </div>
                        <div class="col-6">
                            <span class="bulletin-decision-box" aria-hidden="true"></span>
                            A échoué
                        </div>
                        <div class="col-6">
                            <span class="bulletin-decision-box" aria-hidden="true"></span>
                            Est soumis au repêchage en : ____________________
                        </div>
                    </div>
                </section>

                <p class="small text-secondary mt-1 mb-1 bulletin-footnote">
                    Les coefficients des évaluations ne sont pas utilisés. Aucune décision scolaire n’est calculée automatiquement.
                </p>

                <footer class="bulletin-signatures mt-2">
                    <p class="small mb-1">Fait à Kiwanja, le : ____ / ____ / ________</p>
                    <div class="row g-2 align-items-end">
                        <div class="col-4 text-center">
                            <span class="bulletin-signature-line"></span>
                            <span class="small fw-semibold">Signature de l’élève</span>
                        </div>
                        <div class="col-4 text-center">
                            <span class="bulletin-signature-line"></span>
                            <span class="small fw-semibold">Signature du titulaire de classe</span>
                        </div>
                        <div class="col-4 text-center">
                            <span class="bulletin-signature-line"></span>
                            <span class="small fw-semibold">Nom et signature du préfet des études ou du chef d’établissement</span>
                        </div>
                    </div>
                    <div class="bulletin-stamp mt-2" aria-label="Espace réservé au sceau officiel de l’Institut JIKAZE">
                        Sceau officiel de l’Institut JIKAZE
                    </div>
                </footer>

                <div class="bulletin-footer-line text-center fw-bold mt-2">
                    INSTITUT JIKAZE – Kiwanja, quartier Buturande
                </div>
            </div>
        </div>
    </article>
</div>
@endsection
