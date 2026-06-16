<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard.admin') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-handshake"></i>
        </div>
        <div class="sidebar-brand-text mx-3">TontineBii</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('dashboard.admin') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Tableau de bord</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Gestion Admin -->
    @if (Auth::check() && Auth::user()->isAdmin())
        <div class="sidebar-heading">Administration</div>

        <!-- Utilisateurs -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.index') }}">
                <i class="fas fa-fw fa-users"></i>
                <span>Utilisateurs</span>
            </a>
        </li>

        <!-- Tontines -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tontines.index') }}">
                <i class="fas fa-fw fa-layer-group"></i>
                <span>Tontines</span>
            </a>
        </li>

        <!-- Cotisations -->
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-fw fa-dollar-sign"></i>
                <span>Cotisations</span>
            </a>
        </li>

        <!-- Statistiques -->
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-fw fa-chart-line"></i>
                <span>Statistiques</span>
            </a>
        </li>
    @endif

    <!-- Gestion Gérant -->
    @if (Auth::check() && Auth::user()->isGerant())
        <div class="sidebar-heading">Gestion (Gérant)</div>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tontines.index') }}">
                <i class="fas fa-fw fa-layer-group"></i>
                <span>Mes tontines gérées</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tours.index') }}">
                <i class="fas fa-fw fa-calendar"></i>
                <span>Tours</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('cotisations.index') }}">
                <i class="fas fa-fw fa-dollar-sign"></i>
                <span>Cotisations</span>
            </a>
        </li>
    @endif

    <!-- Section Membre -->
    @if (Auth::check() && Auth::user()->isMembre())
        <div class="sidebar-heading">Mes tontines</div>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tontines.index') }}">
                <i class="fas fa-fw fa-users"></i>
                <span>Mes tontines</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('cotisations.index') }}">
                <i class="fas fa-fw fa-wallet"></i>
                <span>Mes cotisations</span>
            </a>
        </li>
    @endif

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
