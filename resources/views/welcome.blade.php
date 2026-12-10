@extends('layouts.public')

@section('title', 'Institut JIKAZE | Établissement secondaire à Kiwanja')

@section('content')
<main class="public-main">
    @php
        $diapositives = [
            [
                'image' => 'images/institut-jikaze-campus-1.jpg',
                'alt' => 'Vue du terrain et des bâtiments de l’Institut JIKAZE',
                'surtitre' => 'Établissement d’enseignement secondaire',
                'titre' => 'INSTITUT JIKAZE',
                'texte' => 'Former, accompagner et préparer les élèves à poursuivre leur parcours avec confiance.',
            ],
            [
                'image' => 'images/institut-jikaze-campus-2.jpg',
                'alt' => 'Bâtiments et espace extérieur de l’Institut JIKAZE',
                'surtitre' => 'Notre établissement',
                'titre' => 'Un cadre pour apprendre et grandir',
                'texte' => 'À Kiwanja, l’Institut accompagne les élèves dans leurs apprentissages et leur formation.',
            ],
            [
                'image' => 'images/institut-jikaze-campus-3.jpg',
                'alt' => 'Terrain et bâtiments scolaires de l’Institut JIKAZE',
                'surtitre' => 'Parcours d’études',
                'titre' => 'Des options pour construire son parcours',
                'texte' => 'Commerciales et Gestion, Pédagogie normale et Nutrition.',
            ],
        ];
    @endphp

    <section class="public-hero" id="accueil">
        <div
            id="institutCarousel"
            class="carousel slide"
            aria-label="Photos de l’Institut JIKAZE"
            aria-roledescription="carrousel"
        >
            <div class="carousel-indicators">
                @foreach ($diapositives as $diapositive)
                    <button
                        type="button"
                        data-bs-target="#institutCarousel"
                        data-bs-slide-to="{{ $loop->index }}"
                        class="{{ $loop->first ? 'active' : '' }}"
                        @if ($loop->first) aria-current="true" @endif
                        aria-label="Afficher la photo {{ $loop->iteration }}"
                    ></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach ($diapositives as $diapositive)
                    <div class="carousel-item public-carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img
                            src="{{ asset($diapositive['image']) }}"
                            class="d-block w-100 public-carousel-image"
                            alt="{{ $diapositive['alt'] }}"
                            @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                        >
                        <div class="carousel-caption public-carousel-caption">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <p class="public-eyebrow mb-2">{{ $diapositive['surtitre'] }}</p>
                                        @if ($loop->first)
                                            <h1 class="display-4 fw-bold mb-3">{{ $diapositive['titre'] }}</h1>
                                        @else
                                            <h2 class="display-5 fw-bold mb-3">{{ $diapositive['titre'] }}</h2>
                                        @endif
                                        <p class="lead mb-4">{{ $diapositive['texte'] }}</p>
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            <a class="btn btn-outline-light btn-lg" href="#presentation">
                                                Découvrir l’établissement
                                            </a>
                                            <a class="btn btn-light btn-lg fw-semibold text-primary" href="{{ route('connexion') }}">
                                                Accéder à l’administration
                                            </a>
                                        </div>
                                        <span class="badge text-bg-success">
                                            Kiwanja, quartier Buturande
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#institutCarousel"
                data-bs-slide="prev"
                aria-label="Photo précédente"
            >
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#institutCarousel"
                data-bs-slide="next"
                aria-label="Photo suivante"
            >
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    <section class="public-section py-5" id="presentation">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <p class="text-uppercase small fw-bold text-primary mb-2">Présentation</p>
                    <h2 class="display-6 fw-bold public-section-title">Un cadre pour apprendre et grandir</h2>
                </div>
                <div class="col-lg-7">
                    <article class="card public-card">
                        <div class="card-body p-4 p-lg-5">
                            <p class="mb-3">
                                L’Institut JIKAZE est un établissement d’enseignement secondaire situé à
                                Kiwanja, dans le quartier Buturande. Il a pour vocation d’accompagner les
                                élèves dans leurs apprentissages et leur formation.
                            </p>
                            <p class="mb-0 text-secondary">
                                Son engagement éducatif s’appuie sur l’encadrement pédagogique, la vie
                                scolaire et des parcours d’études adaptés aux options organisées par
                                l’établissement.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="public-section py-5 bg-body-tertiary" id="historique">
        <div class="container">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-lg-8">
                    <p class="text-uppercase small fw-bold text-primary mb-2">Notre parcours</p>
                    <h2 class="display-6 fw-bold public-section-title">Historique</h2>
                    <p class="text-secondary mb-0">
                        Les étapes connues de l’histoire de l’Institut JIKAZE.
                    </p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <article class="card public-card">
                        <div class="card-body d-flex gap-3 p-4">
                            <span class="badge text-bg-primary timeline-marker align-self-start">1974</span>
                            <div>
                                <h3 class="h5 fw-bold">Fondation de l’établissement</h3>
                                <p class="text-secondary mb-0">
                                    L’Institut JIKAZE est fondé par l’Abbé HANYURWABAKE.
                                </p>
                            </div>
                        </div>
                    </article>
                </div>
                <div class="col-md-6">
                    <article class="card public-card">
                        <div class="card-body d-flex gap-3 p-4">
                            <span class="badge text-bg-success timeline-marker align-self-start">1980</span>
                            <div>
                                <h3 class="h5 fw-bold">Installation à Kiwanja</h3>
                                <p class="text-secondary mb-0">
                                    L’établissement est transféré à Kiwanja, dans le quartier Buturande.
                                </p>
                            </div>
                        </div>
                    </article>
                </div>
                <div class="col-12">
                    <div class="alert alert-primary d-flex align-items-start gap-3 mb-0" role="note">
                        <span class="badge text-bg-primary">Au fil du temps</span>
                        <span>L’Institut a poursuivi son évolution et s’est développé progressivement.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="public-section py-5" id="options">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="text-uppercase small fw-bold text-primary mb-2">Parcours d’études</p>
                    <h2 class="display-6 fw-bold public-section-title mb-0">Options organisées</h2>
                </div>
                <p class="text-secondary mb-0">Les options présentées par l’Institut JIKAZE.</p>
            </div>
            <div class="row g-3">
                @foreach ([
                    ['initiales' => 'CG', 'nom' => 'Commerciales et Gestion'],
                    ['initiales' => 'PN', 'nom' => 'Pédagogie normale'],
                    ['initiales' => 'NU', 'nom' => 'Nutrition'],
                ] as $option)
                    <div class="col-md-6 col-lg-4">
                        <article class="card public-card">
                            <div class="card-body d-flex align-items-center gap-3 p-4">
                                <span class="public-option-mark" aria-hidden="true">{{ $option['initiales'] }}</span>
                                <h3 class="h5 fw-bold mb-0">{{ $option['nom'] }}</h3>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="public-section py-5 bg-body-tertiary" id="organisation">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5">
                    <p class="text-uppercase small fw-bold text-primary mb-2">Équipe éducative</p>
                    <h2 class="display-6 fw-bold public-section-title">Organisation administrative</h2>
                    <p class="text-secondary mb-0">
                        Les principales fonctions qui contribuent à l’organisation et à l’encadrement scolaire.
                    </p>
                </div>
                <div class="col-lg-7">
                    <div class="card public-card">
                        <ul class="list-group list-group-flush">
                            @foreach ([
                                'Préfet des études',
                                'Directeur des études',
                                'Directeur de discipline',
                                'Secrétaire administratif',
                                'Caissier / Intendant',
                                'Titulaires de classe et enseignants',
                            ] as $fonction)
                                <li class="list-group-item d-flex align-items-center gap-3 px-4 py-3">
                                    <span class="badge text-bg-primary">&nbsp;</span>
                                    <span>{{ $fonction }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="public-section py-5" id="mission">
        <div class="container">
            <div class="text-center mb-4">
                <p class="text-uppercase small fw-bold text-primary mb-2">Notre engagement</p>
                <h2 class="display-6 fw-bold public-section-title">Vision et mission</h2>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <article class="card public-card">
                        <div class="card-body p-4 p-lg-5">
                            <span class="badge text-bg-primary mb-3">Mission</span>
                            <h3 class="h4 fw-bold">Accompagner la formation</h3>
                            <p class="text-secondary mb-0">
                                Offrir un enseignement secondaire et soutenir les élèves dans leurs
                                apprentissages, leur progression et leur parcours de formation.
                            </p>
                        </div>
                    </article>
                </div>
                <div class="col-md-6">
                    <article class="card public-card">
                        <div class="card-body p-4 p-lg-5">
                            <span class="badge text-bg-success mb-3">Vision</span>
                            <h3 class="h4 fw-bold">Préparer l’avenir</h3>
                            <p class="text-secondary mb-0">
                                Contribuer à former des jeunes instruits, responsables et prêts à poursuivre
                                leur cheminement au sein de la société.
                            </p>
                        </div>
                    </article>
                </div>
                <div class="col-12">
                    <div class="card border-0 bg-primary text-white">
                        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-4">
                            <div>
                                <h3 class="h5 fw-bold mb-1">Un renseignement sur l’Institut ?</h3>
                                <p class="mb-0 opacity-75">Retrouvez l’établissement à Kiwanja, quartier Buturande.</p>
                            </div>
                            <a class="btn btn-light text-primary fw-semibold" href="#accueil">Retour en haut</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
