<!-- Nav Bar End

<div class="nav-bar">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
            <a href="#" class="navbar-brand">MENU</a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav mr-auto">
                    <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                    <a href="{{ route('presentation') }}" class="nav-item nav-link {{ request()->routeIs('presentation') ? 'active' : '' }}">Présentation</a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Services</a>
                        <div class="dropdown-menu">
                            <a href="{{ route('services.etudes') }}" class="dropdown-item">Études & Conseil</a>
                            <a href="{{ route('services.genie') }}" class="dropdown-item">Génie Rural & BTP</a>
                            <a href="{{ route('services.audits') }}" class="dropdown-item">Audits & Gestion</a>
                            <a href="{{ route('services.formations') }}" class="dropdown-item">Formations</a>
                            <a href="{{ route('services.informatique') }}" class="dropdown-item">Systèmes Informatiques</a>
                        </div>
                    </div>

                    <a href="{{ route('actualites') }}" class="nav-item nav-link {{ request()->routeIs('actualites') ? 'active' : '' }}">Actualités</a>
                    <a href="{{ route('formation') }}" class="nav-item nav-link {{ request()->routeIs('formation') ? 'active' : '' }}">Formation</a>
                    <a href="{{ route('recrutement') }}" class="nav-item nav-link {{ request()->routeIs('recrutement') ? 'active' : '' }}">Recrutement</a>
                    <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                </div>

                <div class="ml-auto navbar-auth d-flex align-items-center">
                    @auth
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->full_name }}"
                                     width="35" height="35" class="rounded-circle mr-2"> 
                                     <i class="fas fa-user"></i>
                                <span class="d-none d-lg-inline">{{ Auth::user()->first_name ?? Auth::user()->name }}</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                <div class="px-3 py-2">
                                    <h6 class="mb-0">{{ Auth::user()->full_name }}</h6>
                                    <small class="text-muted">{{ Auth::user()->email }}</small>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="fas fa-user mr-2"></i>Mon Profil
                                </a>

                                @if(Auth::user()->isAdmin())
                                    <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                        <i class="fas fa-users mr-2"></i>Gestion Utilisateurs
                                    </a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @else
                        <a class="btn btn-login mr-2" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt mr-2"></i>Connexion
                        </a>
                        <a class="btn btn-register" href="{{ route('register') }}">
                            <i class="fas fa-user-plus mr-2"></i>Inscription
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    </div>
</div>
<div class="wave-divider">
    <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
        <path d="M0,40 C120,80 320,0 520,30 720,60 920,90 1440,40 L1440,0 L0,0 Z"></path>
    </svg>
</div>
 Nav Bar End -->






<div class="nav-bar">
    <div class="container-fluid">

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">


            <a class="navbar-brand logo" href="{{ route('home') }}">
                <img src="{{ asset('img/logosisti.jpg') }}" alt="Logo SISTI">
            </a>


            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">

                <div class="navbar-nav mr-auto">

                    <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>

                    <a href="{{ route('presentation') }}" class="nav-item nav-link {{ request()->routeIs('presentation') ? 'active' : '' }}">Présentation</a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Services</a>

                        <div class="dropdown-menu">
                            <a href="{{ route('services.etudes') }}" class="dropdown-item">Études & Conseil</a>
                            <a href="{{ route('services.genie') }}" class="dropdown-item">Génie Rural & BTP</a>
                            <a href="{{ route('services.audits') }}" class="dropdown-item">Audits & Gestion</a>
                            <a href="{{ route('services.formations') }}" class="dropdown-item">Formations</a>
                            <a href="{{ route('services.informatique') }}" class="dropdown-item">Systèmes Informatiques</a>
                        </div>
                    </div>

                    <a href="{{ route('actualites') }}" class="nav-item nav-link {{ request()->routeIs('actualites') ? 'active' : '' }}">Actualités</a>

                    <a href="{{ route('formation') }}" class="nav-item nav-link {{ request()->routeIs('formation') ? 'active' : '' }}">Formation</a>

                    <a href="{{ route('recrutement') }}" class="nav-item nav-link {{ request()->routeIs('recrutement') ? 'active' : '' }}">Recrutement</a>

                    <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>

                </div>



                <div class="ml-auto navbar-auth d-flex align-items-center">

                    @auth
                        <div class="dropdown">

                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-toggle="dropdown">

                                <img src="{{ Auth::user()->avatar_url }}"
                                     width="35"
                                     height="35"
                                     class="rounded-circle mr-2">

                                <span class="d-none d-lg-inline">
                                    {{ Auth::user()->first_name ?? Auth::user()->name }}
                                </span>

                            </a>

                            <div class="dropdown-menu dropdown-menu-right">

                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    Mon Profil
                                </a>

                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    Tableau de Bord
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item text-danger"
                                   href="#"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                                    Déconnexion

                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                </form>

                            </div>
                        </div>

                    @else

                        <a class="btn btn-login mr-2" href="{{ route('login') }}">
                            Connexion
                        </a>

                        <a class="btn btn-register" href="{{ route('register') }}">
                            Inscription
                        </a>

                    @endauth

                </div>

            </div>

        </nav>

    </div>
</div>






