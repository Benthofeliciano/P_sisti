  <!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>@yield('title', 'SISTI Group - Bureau d\'Études & Services')</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="SISTI Group, Bureau d'Études, Génie Rural, BTP, Formations, Conseil, Bénin, Guinée, Cameroun, Mali" name="keywords">
        <meta content="SISTI Group - Bureau d'Études spécialisé en Études & Conseil, Génie Rural & BTP, Formations & Communications" name="description">

        <link href="{{ asset('img/favicon.ico') }}" rel="icon">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="{{ asset('lib/flaticon/font/flaticon.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/slick/slick.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/slick/slick-theme.css') }}" rel="stylesheet">
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    </head>

    <body>
        <div class="wrapper">
            <!-- Top Bar Start -->
            <div class="top-bar">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-12">
                            <div class="logo">
                                <a href="{{ route('home') }}">
                                    <h1>SISTI GROUP</h1>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-7 d-none d-lg-block">
                            <div class="row">
                                <div class="col-4">
                                    <div class="top-bar-item">
                                        <div class="top-bar-icon">
                                            <i class="flaticon-calendar"></i>
                                        </div>
                                        <div class="top-bar-text">
                                            <h3>Heures d'Ouverture</h3>
                                            <p>Lun - Ven, 8:00 - 18:00</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="top-bar-item">
                                        <div class="top-bar-icon">
                                            <i class="flaticon-call"></i>
                                        </div>
                                        <div class="top-bar-text">
                                            <h3>Appelez-nous</h3>
                                            <p>+229 95 84 77 12</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="top-bar-item">
                                        <div class="top-bar-icon">
                                            <i class="flaticon-send-mail"></i>
                                        </div>
                                        <div class="top-bar-text">
                                            <h3>Email</h3>
                                            <p>sisti.groupe@gmail.com</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Top Bar End -->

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
                                <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                                <a href="{{ route('presentation') }}" class="nav-item nav-link {{ request()->routeIs('presentation') ? 'active' : '' }}">Présentation</a>
                                <a href="{{ route('histoire') }}" class="nav-item nav-link {{ request()->routeIs('histoire') ? 'active' : '' }}">Histoire</a>

                                <!-- Menu déroulant Services (CORRIGÉ) -->
                                <div class="nav-item dropdown">
                                    <a href="#" class="nav-link dropdown-toggle {{ request()->is('services/*') ? 'active' : '' }}" data-toggle="dropdown">Services</a>
                                    <div class="dropdown-menu">
                                        <a href="{{ route('services.etudes') }}" class="dropdown-item">Études & Conseil</a>
                                        <a href="{{ route('services.genie') }}" class="dropdown-item">Génie Rural & BTP</a>
                                        <a href="{{ route('services.audits') }}" class="dropdown-item">Audits & Gestion</a>
                                        <a href="{{ route('services.formations') }}" class="dropdown-item">Formations & Communications</a>
                                        <a href="{{ route('services.administratif') }}" class="dropdown-item">Assistance Administrative</a>
                                        <a href="{{ route('services.finances') }}" class="dropdown-item">Micro finances</a>
                                        <a href="{{ route('services.informatique') }}" class="dropdown-item">Systèmes Informatiques</a>
                                    </div>
                                </div>

                                <a href="{{ route('equipe') }}" class="nav-item nav-link {{ request()->routeIs('equipe') ? 'active' : '' }}">L'Équipe</a>
                                <a href="{{ route('decouvrir') }}" class="nav-item nav-link {{ request()->routeIs('decouvrir') ? 'active' : '' }}">Découvrir</a>
                                <a href="{{ route('documentation') }}" class="nav-item nav-link {{ request()->routeIs('documentation') ? 'active' : '' }}">Documentation</a>
                                <a href="{{ route('localisation') }}" class="nav-item nav-link {{ request()->routeIs('localisation') ? 'active' : '' }}">Localisation</a>
                                <a href="{{ route('actualites') }}" class="nav-item nav-link {{ request()->routeIs('actualites') ? 'active' : '' }}">Actualités</a>
                                <a href="{{ route('formation') }}" class="nav-item nav-link {{ request()->routeIs('formation') ? 'active' : '' }}">Formation</a>
                                <a href="{{ route('recrutement') }}" class="nav-item nav-link {{ request()->routeIs('recrutement') ? 'active' : '' }}">Recrutement</a>
                                <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                            </div>
                            <div class="ml-auto">
                                @auth
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-toggle="dropdown">
                                            {{ Auth::user()->name }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('dashboard') }}">Tableau de bord</a>
                                            <a class="dropdown-item" href="{{ route('profile') }}">Profil</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                Déconnexion
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <a class="btn btn-primary mr-2" href="{{ route('login') }}">Connexion</a>
                                    <a class="btn btn-outline-light" href="{{ route('register') }}">Inscription</a>
                                @endauth
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
            <!-- Nav Bar End -->

            @yield('content')

            <!-- Footer Start -->
            <div class="footer wow fadeIn" data-wow-delay="0.3s">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-lg-3">
                            <div class="footer-contact">
                                <h2>Coordonnées</h2>
                                <p><i class="fa fa-map-marker-alt"></i>Carré EL 72 GBODJO Rue HECM,<br>Maison AHOUANDJINOU<br>Abomey-Calavi – Bénin</p>
                                <p><i class="fa fa-phone-alt"></i>+229 95 84 77 12 (Appel/WhatsApp)</p>
                                <p><i class="fa fa-phone-alt"></i>+229 97 62 82 52</p>
                                <p><i class="fa fa-envelope"></i>sisti.groupe@gmail.com</p>
                                <div class="footer-social">
                                    <a href=""><i class="fab fa-facebook-f"></i></a>
                                    <a href=""><i class="fab fa-linkedin-in"></i></a>
                                    <a href=""><i class="fab fa-twitter"></i></a>
                                    <a href=""><i class="fab fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="footer-link">
                                <h2>Pays d'Implantation</h2>
                                <a href="">Bénin</a>
                                <a href="">Guinée Conakry</a>
                                <a href="">Cameroun</a>
                                <a href="">Mali</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="footer-link">
                                <h2>Services Principaux</h2>
                                <a href="{{ route('services.etudes') }}">Études & Conseil</a>
                                <a href="{{ route('services.genie') }}">Génie Rural & BTP</a>
                                <a href="{{ route('services.audits') }}">Audits & Gestion</a>
                                <a href="{{ route('services.formations') }}">Formations & Communications</a>
                                <a href="{{ route('services.informatique') }}">Systèmes Informatiques</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="newsletter">
                                <h2>Newsletter</h2>
                                <p>
                                    Abonnez-vous pour recevoir nos dernières actualités.
                                </p>
                                <div class="form">
                                    <input class="form-control" placeholder="Votre email">
                                    <button class="btn">S'abonner</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container footer-menu">
                    <div class="f-menu">
                        <a href="">Mentions légales</a>
                        <a href="">Politique de confidentialité</a>
                        <a href="">Cookies</a>
                        <a href="">Aide</a>
                        <a href="">FAQ</a>
                    </div>
                </div>
                <div class="container copyright">
                    <div class="row">
                        <div class="col-md-6">
                            <p>&copy; <a href="{{ route('home') }}">SISTI Group</a>, Tous droits réservés.</p>
                        </div>
                        <div class="col-md-6">
                            <p>Expertise & Excellence depuis 2009</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->

            <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
        </div>

        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
        <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
        <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('lib/isotope/isotope.pkgd.min.js') }}"></script>
        <script src="{{ asset('lib/lightbox/js/lightbox.min.js') }}"></script>
        <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
        <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
        <script src="{{ asset('lib/slick/slick.min.js') }}"></script>
        <script src="{{ asset('js/main.js') }}"></script>
    </body>
</html>
