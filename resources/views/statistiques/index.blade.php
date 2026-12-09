<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques scolaires - Institut JIKAZE</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f6f9;
        }

        h1, h2 {
            color: #243447;
        }

        .cartes {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 25px 0;
        }

        .carte {
            background: white;
            padding: 20px;
            border-radius: 8px;
            min-width: 180px;
            flex: 1;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .carte h3 {
            color: #555;
            font-size: 15px;
        }

        .nombre {
            font-size: 30px;
            font-weight: bold;
            color: #1769aa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-bottom: 30px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #243447;
            color: white;
        }

        .message {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <h1>Institut JIKAZE</h1>
    <h2>Tableau de bord des statistiques scolaires</h2>

    @if($anneeScolaire)
        <p>
            <strong>Année scolaire active :</strong>
            {{ $anneeScolaire->nom }}
        </p>
    @else
        <p class="message">
            Aucune année scolaire n'est actuellement active.
        </p>
    @endif

    <div class="cartes">

        <div class="carte">
            <h3>Nombre total d'élèves</h3>
            <div class="nombre">{{ $totalEleves }}</div>
        </div>

        <div class="carte">
            <h3>Inscriptions actives</h3>
            <div class="nombre">{{ $totalInscriptions }}</div>
        </div>

        <div class="carte">
            <h3>Filles inscrites</h3>
            <div class="nombre">{{ $filles }}</div>
        </div>

        <div class="carte">
            <h3>Garçons inscrits</h3>
            <div class="nombre">{{ $garcons }}</div>
        </div>

    </div>

    <h2>Répartition des élèves par niveau</h2>

    <table>
        <thead>
            <tr>
                <th>Niveau</th>
                <th>Nombre d'élèves</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repartitionNiveaux as $ligne)
                <tr>
                    <td>{{ $ligne->niveau }}</td>
                    <td>{{ $ligne->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Aucune donnée disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Répartition des élèves par option</h2>

    <table>
        <thead>
            <tr>
                <th>Option</th>
                <th>Nombre d'élèves</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repartitionOptions as $ligne)
                <tr>
                    <td>{{ $ligne->option }}</td>
                    <td>{{ $ligne->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Aucune donnée disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Répartition des élèves par classe</h2>

    <table>
        <thead>
            <tr>
                <th>Niveau</th>
                <th>Classe</th>
                <th>Nombre d'élèves</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repartitionClasses as $ligne)
                <tr>
                    <td>{{ $ligne->niveau }}</td>
                    <td>{{ $ligne->classe }}</td>
                    <td>{{ $ligne->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aucune donnée disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Tableau d'homogénéité d'âge par classe</h2>

    <p>
        Les âges sont calculés à partir des dates de naissance
        des élèves, à la date du jour.
    </p>

    <table>
        <thead>
            <tr>
                <th>Classe</th>

                @foreach($agesDisponibles as $age)
                    <th>{{ $age }} ans</th>
                @endforeach

                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @php
                $totalGeneral = 0;
                $totauxParAge = [];
            @endphp

            @forelse($repartitionClasses as $classe)
                @php
                    $totalClasse = 0;
                @endphp

                <tr>
                    <td>{{ $classe->niveau }} {{ $classe->classe }}</td>

                    @foreach($agesDisponibles as $age)
                        @php
                            $effectif = $homogeneiteAges
                                ->where('niveau', $classe->niveau)
                                ->where('classe', $classe->classe)
                                ->where('age', $age)
                                ->sum('total');

                            $totalClasse += $effectif;

                            $totauxParAge[$age] =
                                ($totauxParAge[$age] ?? 0) + $effectif;
                        @endphp

                        <td>{{ $effectif }}</td>
                    @endforeach

                    <td><strong>{{ $totalClasse }}</strong></td>
                </tr>

                @php
                    $totalGeneral += $totalClasse;
                @endphp

            @empty
                <tr>
                    <td colspan="{{ $agesDisponibles->count() + 2 }}">
                        Aucune donnée disponible.
                    </td>
                </tr>
            @endforelse

            @if($repartitionClasses->isNotEmpty())
                <tr>
                    <th>Total général</th>

                    @foreach($agesDisponibles as $age)
                        <th>{{ $totauxParAge[$age] ?? 0 }}</th>
                    @endforeach

                    <th>{{ $totalGeneral }}</th>
                </tr>
            @endif
        </tbody>
    </table>

</body>
</html>
