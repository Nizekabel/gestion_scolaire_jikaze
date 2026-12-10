@extends('layouts.app')

@section('title')
Cahier de côtes — {{ $matiere->nom }}
@endsection

@push('page-styles')
<style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; color: #1f2937; }
        main { max-width: 100%; margin: auto; padding: 22px; background: white; border-radius: 8px; }
        h1, h2 { color: #1e3a8a; }
        .infos { line-height: 1.8; padding: 12px 16px; margin: 15px 0; background: #eef5fb; border-radius: 6px; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; margin: 16px 0; }
        .bouton { display: inline-block; padding: 9px 13px; border: 0; border-radius: 5px; background: #1d4ed8; color: white; text-decoration: none; cursor: pointer; }
        .secondaire { background: #64748b; }
        .table-scroll { overflow-x: auto; }
        table { width: 100%; min-width: max-content; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 7px; border: 1px solid #cbd5e1; text-align: center; }
        thead { position: sticky; top: 0; }
        th { background: #eaf0f6; }
        .groupe { background: #dce6f1; font-weight: bold; }
        .identite { background: #eef2f7; }
        .total { background: #f1f5f9; font-weight: bold; }
        .statut { display: block; margin-top: 3px; font-size: 10px; font-weight: normal; color: #9a3412; }
        .incomplet { padding: 10px 14px; margin: 12px 0; background: #fff7ed; color: #9a3412; border-radius: 5px; }
        .sans-eleves { padding: 18px; background: #f8fafc; }
        @media print {
            @page {
                size: A4 landscape;
                margin: 5mm;
            }

            html,
            body {
                width: 100%;
                min-width: 0;
                padding: 0;
                background: white;
                font-size: 5pt;
            }

            main {
                width: 100%;
                max-width: none;
                padding: 0;
                border-radius: 0;
                overflow: hidden;
            }

            h1 {
                font-size: 11pt;
                text-align: center;
                margin: 0 0 2mm;
            }

            h2 {
                font-size: 7pt;
                margin: 1mm 0;
            }

            .actions { display: none; }

            .infos {
                padding: 1mm 2mm;
                margin: 0 0 2mm;
                background: white;
                border: 1px solid #555;
                font-size: 6pt;
                line-height: 1.2;
            }

            .incomplet,
            .sans-eleves {
                padding: 1mm 2mm;
                margin: 1mm 0;
                font-size: 6pt;
            }

            .table-scroll {
                width: 100%;
                overflow: visible;
            }

            table {
                width: 100%;
                min-width: 0;
                table-layout: fixed;
                font-size: 5pt;
                line-height: 1;
            }

            th,
            td {
                padding: 1px 1.5px;
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            th:nth-child(1) {
                width: 3%;
            }

            th:nth-child(2) {
                width: 7%;
            }

            th:nth-child(3) {
                width: 10%;
            }

            thead {
                position: static;
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .statut {
                font-size: 4pt;
                line-height: 1;
            }
        }
    </style>
@endpush

@section('content')
<main>
    <h1>INSTITUT JIKAZE — CAHIER DE CÔTES</h1>
    <div class="infos">
        <strong>Année scolaire :</strong> {{ $annee->nom }} &nbsp;|&nbsp;
        <strong>Classe :</strong> {{ $classe->nom }} &nbsp;|&nbsp;
        <strong>Matière :</strong> {{ $matiere->nom }} &nbsp;|&nbsp;
        <strong>Calcul des périodes :</strong>
        {{ $matiere->conversion_sur_dix ? 'conversion sur 10' : 'sans conversion sur 10' }}
    </div>

    <div class="actions">
        <a class="bouton secondaire" href="{{ route('cahiers_cotes.index', ['annee_scolaire_id' => $annee->id, 'classe_id' => $classe->id]) }}">
            Retour à la liste
        </a>
        <button class="bouton" type="button" onclick="window.print()">Imprimer (A4 paysage)</button>
        <a class="bouton" href="{{ route('cahiers_cotes.exporter', [$annee, $classe, $matiere]) }}">Exporter en Excel</a>
    </div>

    @if (collect($cahier['lignes'])->contains(fn ($ligne) => $ligne['totalAnnuel']['aEvaluations'] && ! $ligne['totalAnnuel']['complet']))
        <div class="incomplet">
            Certains résultats sont provisoires : des notes d’évaluations actives ne sont pas encore saisies.
            Les notes manquantes ne sont pas considérées comme des zéros.
        </div>
    @endif

    @if ($cahier['lignes']->isEmpty())
        <p class="sans-eleves">Aucune inscription active n’a été trouvée pour cette classe et cette année scolaire.</p>
    @else
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th class="groupe identite" rowspan="2">N°</th>
                        <th class="groupe identite" rowspan="2">Matricule</th>
                        <th class="groupe identite" rowspan="2">Nom complet</th>
                        @foreach ([1, 2] as $numero)
                            <th class="groupe" colspan="{{ count($cahier['evaluationsParPeriode'][$numero]) + 1 }}">
                                Période {{ ['I', 'II'][$numero - 1] }}
                            </th>
                        @endforeach
                        <th class="groupe" colspan="{{ count($cahier['examensParSemestre'][1]) + 1 }}">Examen du premier semestre</th>
                        <th class="groupe total" rowspan="2">Total du premier semestre</th>
                        @foreach ([3, 4] as $numero)
                            <th class="groupe" colspan="{{ count($cahier['evaluationsParPeriode'][$numero]) + 1 }}">
                                Période {{ ['III', 'IV'][$numero - 3] }}
                            </th>
                        @endforeach
                        <th class="groupe" colspan="{{ count($cahier['examensParSemestre'][2]) + 1 }}">Examen du deuxième semestre</th>
                        <th class="groupe total" rowspan="2">Total du deuxième semestre</th>
                        <th class="groupe total" rowspan="2">Total annuel</th>
                    </tr>
                    <tr>
                        @foreach ([1, 2, 3, 4] as $numero)
                            @foreach ($cahier['evaluationsParPeriode'][$numero] as $evaluation)
                                <th>{{ $evaluation->type }}<br>{{ $evaluation->titre }}<br>/ {{ $evaluation->bareme }}</th>
                            @endforeach
                            <th class="total">Total période {{ ['I', 'II', 'III', 'IV'][$numero - 1] }}{{ $matiere->conversion_sur_dix ? ' / 10' : '' }}</th>
                            @if ($numero === 2)
                                @foreach ($cahier['examensParSemestre'][1] as $examen)
                                    <th>{{ $examen->type }}<br>{{ $examen->titre }}<br>/ {{ $examen->bareme }}</th>
                                @endforeach
                                <th class="total">Total examen S1{{ $matiere->conversion_sur_dix ? ' / 10' : '' }}</th>
                            @endif
                            @if ($numero === 4)
                                @foreach ($cahier['examensParSemestre'][2] as $examen)
                                    <th>{{ $examen->type }}<br>{{ $examen->titre }}<br>/ {{ $examen->bareme }}</th>
                                @endforeach
                                <th class="total">Total examen S2{{ $matiere->conversion_sur_dix ? ' / 10' : '' }}</th>
                            @endif
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cahier['lignes'] as $ligne)
                        <tr>
                            <td>{{ $ligne['numero'] }}</td>
                            <td>{{ $ligne['inscription']->eleve->matricule }}</td>
                            <td>{{ $ligne['nomComplet'] }}</td>
                            @foreach ([1, 2, 3, 4] as $numero)
                                @foreach ($cahier['evaluationsParPeriode'][$numero] as $evaluation)
                                    <td>{{ $ligne['notes'][$evaluation->id] ?? '—' }}</td>
                                @endforeach
                                <td class="total">
                                    @include('cahiers_cotes.partials.total', ['total' => $ligne['totauxPeriode'][$numero]])
                                </td>
                                @if ($numero === 2)
                                    @foreach ($cahier['examensParSemestre'][1] as $examen)
                                        <td>{{ $ligne['notes'][$examen->id] ?? '—' }}</td>
                                    @endforeach
                                    <td class="total">
                                        @include('cahiers_cotes.partials.total', ['total' => $ligne['totauxExamen'][1]])
                                    </td>
                                    <td class="total">
                                        @include('cahiers_cotes.partials.total', ['total' => $ligne['totauxSemestre'][1]])
                                    </td>
                                @endif
                                @if ($numero === 4)
                                    @foreach ($cahier['examensParSemestre'][2] as $examen)
                                        <td>{{ $ligne['notes'][$examen->id] ?? '—' }}</td>
                                    @endforeach
                                    <td class="total">
                                        @include('cahiers_cotes.partials.total', ['total' => $ligne['totauxExamen'][2]])
                                    </td>
                                    <td class="total">
                                        @include('cahiers_cotes.partials.total', ['total' => $ligne['totauxSemestre'][2]])
                                    </td>
                                    <td class="total">
                                        @include('cahiers_cotes.partials.total', ['total' => $ligne['totalAnnuel']])
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</main>
@endsection
