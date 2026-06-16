<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Bouton Sidebar Toggle (mobile) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Branding dynamique -->
    <a class="navbar-brand"
        href="@if (Auth::check() && Auth::user()->isAdmin()) {{ route('dashboard.admin') }}
             @elseif(Auth::check() && Auth::user()->isGerant())
                 {{ route('dashboard.gerant') }}
             @elseif(Auth::check() && Auth::user()->isMembre())
                 {{ route('dashboard.membre') }}
             @else
                 {{ route('home') }} @endif">
        TontineBii
    </a>

    <!-- Liens filtrés par rôle -->
    {{-- <ul class="navbar-nav">
        @if (Auth::check() && Auth::user()->isAdmin())
            <li class="nav-item"><a class="nav-link" href="{{ route('tontines.index') }}"><i
                        class="fas fa-layer-group"></i> Toutes les tontines</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('tours.index') }}"><i class="fas fa-calendar"></i>
                    Tous les tours</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('cotisations.index') }}"><i
                        class="fas fa-dollar-sign"></i> Toutes les cotisations</a></li>
        @elseif(Auth::check() && Auth::user()->isGerant())
            <li class="nav-item"><a class="nav-link" href="{{ route('tontines.index') }}"><i
                        class="fas fa-layer-group"></i> Mes tontines gérées</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('tours.index') }}"><i class="fas fa-calendar"></i>
                    Tours de mes tontines</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('cotisations.index') }}"><i
                        class="fas fa-dollar-sign"></i> Cotisations de mes tontines</a></li>
        @elseif(Auth::check() && Auth::user()->isMembre())
            <li class="nav-item"><a class="nav-link" href="{{ route('tontines.index') }}"><i class="fas fa-users"></i>
                    Mes tontines</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('cotisations.index') }}"><i
                        class="fas fa-wallet"></i> Mes cotisations</a></li>
        @endif
    </ul> --}}
    <ul class="navbar-nav">
        @if (Auth::check() && Auth::user()->isAdmin())
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tontines.index') }}">
                    <i class="fas fa-layer-group"></i> Toutes les tontines
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tours.next') }}">
                    <i class="fas fa-calendar"></i> Tours A venir
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('cotisations.index') }}">
                    <i class="fas fa-dollar-sign"></i> Toutes les cotisations
                </a>
            </li>
        @elseif(Auth::check() && Auth::user()->isGerant())
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tontines.index') }}">
                    <i class="fas fa-layer-group"></i> Mes tontines gérées
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tours.next') }}">
                    <i class="fas fa-calendar"></i> Tours A venir
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('cotisations.index') }}">
                    <i class="fas fa-dollar-sign"></i> Cotisations de mes tontines
                </a>
            </li>
        @elseif(Auth::check() && Auth::user()->isMembre())
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tontines.index') }}">
                    <i class="fas fa-users"></i> Mes tontines
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tours.next') }}">
                    <i class="fas fa-calendar"></i> Mes tours A venir
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('cotisations.index') }}">
                    <i class="fas fa-wallet"></i> Mes cotisations
                </a>
            </li>
        @endif
    </ul>

    <!-- Menu utilisateur aligné à droite -->
    <ul class="navbar-nav ml-auto">
        @guest
            <li class="nav-item">
                <a class="nav-link" href="{{ route('register') }}">
                    <i class="fas fa-user-plus"></i> Créer un compte
                </a>
            </li>
        @else
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="me-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                    <img class="img-profile rounded-circle" src="{{ asset('img/default-user.png') }}">
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                        <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profil
                    </a>
                    <a class="dropdown-item" href="{{ route('settings') }}">
                        <i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i> Paramètres
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Déconnexion
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        @endguest
    </ul>
</nav>
