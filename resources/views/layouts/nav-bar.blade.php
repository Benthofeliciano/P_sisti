<!-- Nav Bar Start -->
<div class="nav-bar">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
            <a href="#" class="navbar-brand">MENU</a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav mr-auto">
                    <a href="{{ url('/') }}" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Accueil</a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('presentation') || request()->is('histoire') || request()->is('equipe') ? 'active' : '' }}" data-toggle="dropdown">
                            À Propos
                        </a>
                        <div class="dropdown-menu">
                            <a href="{{ url('/presentation') }}" class="dropdown-item {{ request()->is('presentation') ? 'active' : '' }}">Présentation</a>
                            <a href="{{ url('/histoire') }}" class="dropdown-item {{ request()->is('histoire') ? 'active' : '' }}">Histoire</a>
                            <a href="{{ url('/equipe') }}" class="dropdown-item {{ request()->is('equipe') ? 'active' : '' }}">L'Équipe</a>
                            <a href="{{ url('/decouvrir') }}" class="dropdown-item {{ request()->is('decouvrir') ? 'active' : '' }}">Découvrir</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('services/*') ? 'active' : '' }}" data-toggle="dropdown">
                            Nos Services
                        </a>
                        <div class="dropdown-menu">
                            <a href="{{ url('/services/etudes-conseil') }}" class="dropdown-item {{ request()->is('services/etudes-conseil') ? 'active' : '' }}">Études & Conseil</a>
                            <a href="{{ url('/services/genie-rural-btp') }}" class="dropdown-item {{ request()->is('services/genie-rural-btp') ? 'active' : '' }}">Génie Rural & BTP</a>
                            <a href="{{ url('/services/audits-gestion') }}" class="dropdown-item {{ request()->is('services/audits-gestion') ? 'active' : '' }}">Audits & Gestion des projets</a>
                            <a href="{{ url('/services/formations-communications') }}" class="dropdown-item {{ request()->is('services/formations-communications') ? 'active' : '' }}">Formations & Communications</a>
                            <a href="{{ url('/services/assistance-administrative-grh') }}" class="dropdown-item {{ request()->is('services/assistance-administrative-grh') ? 'active' : '' }}">Assistance Administrative & GRH</a>
                            <a href="{{ url('/services/micro-finances-services-financiers') }}" class="dropdown-item {{ request()->is('services/micro-finances-services-financiers') ? 'active' : '' }}">Micro finances & Services financiers</a>
                            <a href="{{ url('/services/systemes-informatiques-reseaux-telecom') }}" class="dropdown-item {{ request()->is('services/systemes-informatiques-reseaux-telecom') ? 'active' : '' }}">Systèmes informatiques & Réseaux télécom</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ request()->is('actualites') || request()->is('formation') || request()->is('recrutement') || request()->is('documentation') || request()->is('localisation') ? 'active' : '' }}" data-toggle="dropdown">
                            Ressources
                        </a>
                        <div class="dropdown-menu">
                            <a href="{{ url('/actualites') }}" class="dropdown-item {{ request()->is('actualites') ? 'active' : '' }}">Actualités</a>
                            <a href="{{ url('/formation') }}" class="dropdown-item {{ request()->is('formation') ? 'active' : '' }}">Formation</a>
                            <a href="{{ url('/recrutement') }}" class="dropdown-item {{ request()->is('recrutement') ? 'active' : '' }}">Recrutement</a>
                            <a href="{{ url('/documentation') }}" class="dropdown-item {{ request()->is('documentation') ? 'active' : '' }}">Documentation</a>
                            <a href="{{ url('/localisation') }}" class="dropdown-item {{ request()->is('localisation') ? 'active' : '' }}">Localisation</a>
                        </div>
                    </div>

                    <a href="{{ url('/contact') }}" class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
                </div>




<!-- Dans la navbar, à côté des autres liens -->
<div class="ml-auto">
    @auth
        <div class="dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
               data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->full_name }}"
                     width="35" height="35" class="rounded-circle me-2">
                <span class="d-none d-lg-inline">{{ Auth::user()->first_name ?? Auth::user()->name }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <div class="px-3 py-2">
                    <h6 class="mb-0">{{ Auth::user()->full_name }}</h6>
                    <small class="text-muted">{{ Auth::user()->email }}</small>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('profile.show') }}">
                    <i class="fas fa-user me-2"></i>Mon Profil
                </a>
                <a class="dropdown-item" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
                </a>
                @if(Auth::user()->isAdmin())
                    <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users me-2"></i>Gestion Utilisateurs
                    </a>
                @endif
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    @else
        <a class="btn btn-primary me-2" href="{{ route('login') }}">
            <i class="fas fa-sign-in-alt me-2"></i>Connexion
        </a>
        <a class="btn btn-outline-light" href="{{ route('register') }}">
            <i class="fas fa-user-plus me-2"></i>Inscription
        </a>
    @endauth
</div>











                <div class="ml-auto d-lg-none">
                    @if(auth()->check())
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                {{ auth()->user()->name }}
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ url('/dashboard') }}">Tableau de bord</a>
                                <a class="dropdown-item" href="{{ url('/profile') }}">Profil</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                                    Déconnexion
                                </a>
                                <form id="logout-form-mobile" action="{{ url('/logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @else
                        <a class="btn btn-primary mr-2" href="{{ url('/login') }}">Connexion</a>
                        <a class="btn btn-outline-light" href="{{ url('/register') }}">Inscription</a>
                    @endif
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Nav Bar End -->
