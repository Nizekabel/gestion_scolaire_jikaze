<nav
    class="app-sidebar offcanvas-lg offcanvas-start nav flex-column"
    tabindex="-1"
    id="appSidebar"
    aria-labelledby="appSidebarTitle"
>
    @php
        $user = auth()->user();
        $hasSchoolAccess = $user?->hasRole(
            \App\UserRole::Administrator,
            \App\UserRole::Prefect,
            \App\UserRole::Secretary,
        );
        $hasTeacherAccess = $user?->hasRole(\App\UserRole::Teacher);
        $hasStudentAccess = $user?->hasRole(\App\UserRole::Student);
        $hasAccountantAccess = $user?->hasRole(\App\UserRole::Accountant);
        $dashboardRoute = match ($user?->role) {
            \App\UserRole::Student => route('eleve.dashboard'),
            \App\UserRole::Accountant => route('finance.dashboard'),
            \App\UserRole::Teacher => route('teacher.dashboard'),
            \App\UserRole::Secretary => route('secretary.dashboard'),
            \App\UserRole::Prefect => route('prefect.dashboard'),
            default => route('dashboard'),
        };
        $hasFinancialAccess = $user?->hasRole(
            \App\UserRole::Administrator,
            \App\UserRole::Prefect,
            \App\UserRole::Accountant,
        );
        $hasFinancialManagement = $user?->hasRole(
            \App\UserRole::Administrator,
            \App\UserRole::Accountant,
        );
        $hasReportsAccess = $user?->hasRole(
            \App\UserRole::Administrator,
            \App\UserRole::Prefect,
            \App\UserRole::Secretary,
            \App\UserRole::Accountant,
        );
    @endphp

    <div class="offcanvas-header d-lg-none">
        <h2 class="offcanvas-title fs-6 fw-bold" id="appSidebarTitle">Navigation</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Fermer"></button>
    </div>

    <div class="offcanvas-body">
        <a
            class="nav-link app-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            href="{{ $dashboardRoute }}"
            @if (request()->routeIs('dashboard', 'finance.dashboard', 'teacher.dashboard', 'secretary.dashboard', 'prefect.dashboard', 'eleve.dashboard')) aria-current="page" @endif
        >
            <span class="app-nav-icon" aria-hidden="true">01</span>
            Tableau de bord
        </a>

        @if ($hasStudentAccess)
            <div class="app-nav-heading">Mon espace</div>
            <a class="nav-link app-nav-link {{ request()->routeIs('eleve.notes') ? 'active' : '' }}" href="{{ route('eleve.notes') }}">
                <span class="app-nav-icon" aria-hidden="true">NO</span>
                Mes notes
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('eleve.bulletin') ? 'active' : '' }}" href="{{ route('eleve.bulletin') }}">
                <span class="app-nav-icon" aria-hidden="true">BU</span>
                Mon bulletin
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('eleve.password.*') ? 'active' : '' }}" href="{{ route('eleve.password.edit') }}">
                <span class="app-nav-icon" aria-hidden="true">MD</span>
                Mon code personnel
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('eleve.profile') ? 'active' : '' }}" href="{{ route('eleve.profile') }}">
                <span class="app-nav-icon" aria-hidden="true">PR</span>
                Mon profil
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('eleve.notifications') ? 'active' : '' }}" href="{{ route('eleve.notifications') }}">
                <span class="app-nav-icon" aria-hidden="true">NO</span>
                Mes notifications
            </a>
        @endif

        @if (! $hasStudentAccess)
        @if ($user?->hasRole(
            \App\UserRole::Administrator,
            \App\UserRole::Prefect,
            \App\UserRole::Secretary,
            \App\UserRole::Accountant,
            \App\UserRole::Teacher,
        ))
            <div class="app-nav-heading">Mon compte</div>
            <a class="nav-link app-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <span class="app-nav-icon" aria-hidden="true">PR</span>
                Mon profil
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
                <span class="app-nav-icon" aria-hidden="true">NO</span>
                Notifications
            </a>
        @endif

        @if ($hasSchoolAccess)
        <div class="app-nav-heading">Scolarité</div>
        <a class="nav-link app-nav-link {{ request()->routeIs('annees_scolaires.*') ? 'active' : '' }}" href="{{ route('annees_scolaires.index') }}">
            <span class="app-nav-icon" aria-hidden="true">AS</span>
            Années scolaires
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('periodes_scolaires.*') ? 'active' : '' }}" href="{{ route('periodes_scolaires.index') }}">
            <span class="app-nav-icon" aria-hidden="true">PS</span>
            Périodes scolaires
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('classes.*', 'listes_classes.*') ? 'active' : '' }}" href="{{ route('classes.index') }}">
            <span class="app-nav-icon" aria-hidden="true">CL</span>
            Classes
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('eleves.*', 'historiques_scolaires.*') ? 'active' : '' }}" href="{{ route('eleves.index') }}">
            <span class="app-nav-icon" aria-hidden="true">EL</span>
            Élèves
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('inscriptions.*', 'changements_classes.*', 'certificats_inscriptions.*') ? 'active' : '' }}" href="{{ route('inscriptions.index') }}">
            <span class="app-nav-icon" aria-hidden="true">IN</span>
            Inscriptions
        </a>

        <div class="app-nav-heading">Pédagogie</div>
        <a class="nav-link app-nav-link {{ request()->routeIs('matieres.*', 'affectations_matieres.*') ? 'active' : '' }}" href="{{ route('matieres.index') }}">
            <span class="app-nav-icon" aria-hidden="true">MA</span>
            Matières
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('evaluations.*') ? 'active' : '' }}" href="{{ route('evaluations.index') }}">
            <span class="app-nav-icon" aria-hidden="true">EV</span>
            Évaluations
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('notes.*') ? 'active' : '' }}" href="{{ route('notes.index') }}">
            <span class="app-nav-icon" aria-hidden="true">NO</span>
            Notes
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('cahiers_cotes.*') ? 'active' : '' }}" href="{{ route('cahiers_cotes.index') }}">
            <span class="app-nav-icon" aria-hidden="true">CC</span>
            Cahiers de côtes
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('bulletins.*') ? 'active' : '' }}" href="{{ route('bulletins.index') }}">
            <span class="app-nav-icon" aria-hidden="true">BU</span>
            Bulletins scolaires
        </a>

        @endif

        @if ($hasTeacherAccess)
            <div class="app-nav-heading">Mes enseignements</div>
            <a class="nav-link app-nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}" href="{{ route('classes.index') }}">
                <span class="app-nav-icon" aria-hidden="true">CL</span>
                Mes classes
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('eleves.*') ? 'active' : '' }}" href="{{ route('eleves.index') }}">
                <span class="app-nav-icon" aria-hidden="true">EL</span>
                Mes élèves
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('matieres.*') ? 'active' : '' }}" href="{{ route('matieres.index') }}">
                <span class="app-nav-icon" aria-hidden="true">MA</span>
                Mes matières
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('evaluations.*') ? 'active' : '' }}" href="{{ route('evaluations.index') }}">
                <span class="app-nav-icon" aria-hidden="true">EV</span>
                Mes évaluations
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('notes.*') ? 'active' : '' }}" href="{{ route('notes.index') }}">
                <span class="app-nav-icon" aria-hidden="true">NO</span>
                Mes notes
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('cahiers_cotes.*') ? 'active' : '' }}" href="{{ route('cahiers_cotes.index') }}">
                <span class="app-nav-icon" aria-hidden="true">CC</span>
                Mes cahiers
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('bulletins.*') ? 'active' : '' }}" href="{{ route('bulletins.index') }}">
                <span class="app-nav-icon" aria-hidden="true">BU</span>
                Bulletins
            </a>
        @endif

        @if ($hasFinancialAccess)
        <div class="app-nav-heading">Finances</div>
        @if ($hasFinancialManagement)
        <a class="nav-link app-nav-link {{ request()->routeIs('types_frais_scolaires.*') ? 'active' : '' }}" href="{{ route('types_frais_scolaires.index') }}">
            <span class="app-nav-icon" aria-hidden="true">TF</span>
            Types de frais
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('tarifs_frais_scolaires.*') ? 'active' : '' }}" href="{{ route('tarifs_frais_scolaires.index') }}">
            <span class="app-nav-icon" aria-hidden="true">TA</span>
            Tarifs scolaires
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('paiements_frais_scolaires.*') ? 'active' : '' }}" href="{{ route('paiements_frais_scolaires.index') }}">
            <span class="app-nav-icon" aria-hidden="true">PA</span>
            Paiements
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('carnet_recus.*') ? 'active' : '' }}" href="{{ route('carnet_recus.index') }}">
            <span class="app-nav-icon" aria-hidden="true">RE</span>
            Carnet des reçus
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('etats_financiers.*') ? 'active' : '' }}" href="{{ route('etats_financiers.index') }}">
            <span class="app-nav-icon" aria-hidden="true">EF</span>
            États financiers
        </a>
        @else
        <a class="nav-link app-nav-link {{ request()->routeIs('carnet_recus.*') ? 'active' : '' }}" href="{{ route('carnet_recus.index') }}">
            <span class="app-nav-icon" aria-hidden="true">RE</span>
            Carnet des reçus
        </a>
        <a class="nav-link app-nav-link {{ request()->routeIs('etats_financiers.*') ? 'active' : '' }}" href="{{ route('etats_financiers.index') }}">
            <span class="app-nav-icon" aria-hidden="true">EF</span>
            États financiers
        </a>
        @endif
        @endif

        @if ($hasReportsAccess)
        <div class="app-nav-heading">Rapports</div>
        <a class="nav-link app-nav-link {{ request()->routeIs('statistiques.*') ? 'active' : '' }}" href="{{ route('statistiques.index') }}">
            <span class="app-nav-icon" aria-hidden="true">ST</span>
            Statistiques
        </a>
        @endif

        @if ($user?->hasRole(\App\UserRole::Administrator))
            <div class="app-nav-heading">Administration</div>
            <a class="nav-link app-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <span class="app-nav-icon" aria-hidden="true">UT</span>
                Utilisateurs
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('activity_logs.*') ? 'active' : '' }}" href="{{ route('activity_logs.index') }}">
                <span class="app-nav-icon" aria-hidden="true">JA</span>
                Journal d’activité
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}" href="{{ route('backups.index') }}">
                <span class="app-nav-icon" aria-hidden="true">SA</span>
                Sauvegardes
            </a>
            <a class="nav-link app-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                <span class="app-nav-icon" aria-hidden="true">PA</span>
                Paramètres
            </a>
        @endif
        @endif
    </div>
</nav>
