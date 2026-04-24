@extends('layouts.master')

@section('title', 'SISTI - Bureau d\'Études & Services Professionnels')

@section('content')
    <!-- Carousel Start -->
    <div id="carousel" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carousel" data-slide-to="0" class="active"></li>
            <li data-target="#carousel" data-slide-to="1"></li>
            <li data-target="#carousel" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('img/carousel-1.jpg') }}" alt="Expertise SISTI">
                <div class="carousel-caption">
                    <p class="animated fadeInRight">Expertise Multisectorielle</p>
                    <h1 class="animated fadeInLeft">Solutions Innovantes pour Votre Croissance</h1>
                    <a class="btn animated fadeInUp" href="{{ route('contact') }}">Demander un Devis</a>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/carousel-2.jpg') }}" alt="Formation SISTI">
                <div class="carousel-caption">
                    <p class="animated fadeInRight">Formations Professionnelles</p>
                    <h1 class="animated fadeInLeft">Développez Vos Compétences</h1>
                    <a class="btn animated fadeInUp" href="{{ route('formation') }}">Voir Nos Formations</a>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/carousel-3.jpg') }}" alt="Conseil SISTI">
                <div class="carousel-caption">
                    <p class="animated fadeInRight">Conseil & Accompagnement</p>
                    <h1 class="animated fadeInLeft">Optimisez Votre Performance</h1>
                    <a class="btn animated fadeInUp" href="{{ route('presentation') }}">Découvrir Nos Services</a>
                </div>
            </div>
        </div>

        <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Précédent</span>
        </a>
        <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Suivant</span>
        </a>
    </div>
    <!-- Carousel End -->

    <!-- Présentation Rapide Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row align-items-center">


<!-- ================= PRÉSENTATION RAPIDE ================= -->
<div class="col-lg-6">
                <div class="section-header text-left">
                    <p>Bienvenue chez <strong>SISTI GROUP</strong></p>
                    <h2>Plus de 25 ans d’expertise cumulée</h2>
                </div>
                <p>
                    Créé en 2008 sous la dénomination <strong>SISTI SARL</strong>,
                    à la suite de la réorganisation du <strong>BECG fondé en 1996</strong>,
                    le Groupe SISTI s’est imposé comme un acteur majeur du conseil,
                    de la formation et de l’ingénierie en Afrique.
                </p>
                <p class="card-text">
                        Le Bureau d'Étude <strong>SISTI</strong> est une entreprise spécialisée dans le conseil et les services techniques.
                        Avec des implantations au Bénin, en Guinée Conakry, au Cameroun et au Mali, nous offrons une expertise
                        multisectorielle de qualité.
                </p>
                <a class="btn btn-primary mt-2" href="{{ route('presentation') }}">En savoir plus</a>
                <a class="btn btn-outline-primary mt-2" href="{{ route('histoire') }}">Notre Histoire</a>
            </div>
<!-- ================= END PRÉSENTATION RAPIDE ================= -->
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="counter-item text-center">
                                <i class="flaticon-worker fa-3x text-primary mb-3"></i>
                                <h3 class="counter">256</h3>
                                <p>Experts Qualifiés</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="counter-item text-center">
                                <i class="flaticon-building fa-3x text-primary mb-3"></i>
                                <h3 class="counter">4</h3>
                                <p>Pays d'Implantation</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="counter-item text-center">
                                <i class="flaticon-address fa-3x text-primary mb-3"></i>
                                <h3 class="counter">568</h3>
                                <p>Projets Réalisés</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="counter-item text-center">
                                <i class="flaticon-crane fa-3x text-primary mb-3"></i>
                                <h3 class="counter">25</h3>
                                <p>Années d'Expérience</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Présentation Rapide End -->

  <div class="container py-5">
    <h1 class="text-center mb-5">Notre Histoire</h1>

    <div class="timeline">
        <div class="timeline-item">
            <div class="timeline-date">2009</div>
            <div class="timeline-content">
                <h4>Fondation de SISTI</h4>
                <p>Création du Bureau d'Étude SISTI au Bénin avec une équipe de 5 experts.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2012</div>
            <div class="timeline-content">
                <h4>Expansion en Guinée Conakry</h4>
                <p>Ouverture de notre première antenne internationale en Guinée Conakry.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2015</div>
            <div class="timeline-content">
                <h4>Implantation au Cameroun</h4>
                <p>Établissement d'une nouvelle base opérationnelle au Cameroun.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2018</div>
            <div class="timeline-content">
                <h4>Ouverture au Mali</h4>
                <p>Extension de nos services au Mali avec une équipe locale.</p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2024</div>
            <div class="timeline-content">
                <h4>Lancement de la Plateforme Numérique</h4>
                <p>Développement de notre plateforme en ligne pour mieux servir nos clients.</p>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    max-width: 900px;
    margin: auto;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    width: 3px;
    background: #1a5f7a;
    top: 0;
    bottom: 0;
}

.timeline-item {
    position: relative;
    margin: 60px 0;
}

.timeline-date {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    background: #1a5f7a;
    color: white;
    padding: 8px 18px;
    border-radius: 20px;
    font-weight: bold;
    z-index: 2;
    transition: 0.5s;
}

.timeline-content {
    width: 45%;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: 0.4s;
}

.timeline-content:hover{
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.timeline-item:nth-child(odd) .timeline-content {
    margin-left: 55%;
}

.timeline-item:nth-child(even) .timeline-content {
    margin-right: 55%;
}

/* ANIMATION */

.reveal-left{
    opacity:0;
    transform:translateX(-120px);
    transition:1s all ease;
}

.reveal-right{
    opacity:0;
    transform:translateX(120px);
    transition:1s all ease;
}

.reveal-title{
    opacity:0;
    transform:translateY(60px);
    transition:1s;
}

.active{
    opacity:1;
    transform:translateX(0) translateY(0);
}
</style>

    <!-- Nos Domaines d'Expertise Start -->
    <div class="service bg-light py-5">
        <div class="container">
            <div class="section-header text-center">
                <p>Nos Domaines d'Expertise</p>
                <h2>Services Professionnels</h2>
            </div>
            <div class="row">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-item">
                        <div class="service-img">
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}">
                            <div class="service-overlay">
                                <p>{{ $service['description'] }}</p>
                            </div>
                        </div>
                        <div class="service-text">
                            <h3>{{ $service['title'] }}</h3>
                            <a class="btn" href="{{ route($service['route']) }}">+</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Nos Domaines d'Expertise End -->
    <div class="wrapper">
       <!-- Video Start -->
<div class="video wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center">
        <button
            type="button"
            class="btn-play"
            data-toggle="modal"
            data-target="#videoModal">
            <span></span>
        </button>
    </div>
</div>




    </div>



    <!-- Section Connexion/Inscription Start -->
    @guest
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="section-header text-left">
                    <h2>Espace Client</h2>
                    <p>Accédez à votre espace personnel</p>
                </div>
                <p>
                    Créez votre compte pour bénéficier de services personnalisés, suivre vos projets,
                    accéder à des ressources exclusives et participer à nos formations.
                </p>
                <div class="mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg mr-3">
                        <i class="fas fa-user-plus mr-2"></i>Créer un Compte
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Se Connecter
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="benefits-list">
                    <h4 class="mb-4">Avantages de l'inscription :</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Suivi personnalisé de vos projets
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Accès aux ressources documentaires
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Inscriptions prioritaires aux formations
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Alertes sur les nouvelles opportunités
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success mr-2"></i>
                            Support technique dédié
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @endguest
    <!-- Section Connexion/Inscription End -->

   <!-- Mot du Directeur Général Start -->
<div class="container py-5 dg-container">

    <div class="row align-items-center">

        <!-- Photo DG -->
        <div class="col-lg-4 text-center">
            <div class="dg-photo">
                <img src="{{ asset('img/DG_SISTI.jpg') }}" alt="Directeur Général SISTI" class="img-fluid rounded-circle">
            </div>
        </div>

        <!-- Message -->
        <div class="col-lg-8">
            <div class="dg-message">
                <p>
                    Depuis sa création, <strong>SISTI GROUP</strong> s'engage à offrir
                    des services de qualité dans les domaines du conseil,
                    de l'ingénierie et de la formation professionnelle.
                </p>

                <p>
                    Notre ambition est d'accompagner les entreprises,
                    les institutions et les organisations dans leur
                    développement à travers des solutions innovantes
                    adaptées aux réalités africaines.
                </p>

                <p>
                    Grâce à une équipe d'experts qualifiés et à une
                    présence dans plusieurs pays, nous poursuivons
                    notre mission : contribuer activement au
                    développement durable et à la performance
                    des organisations que nous accompagnons.
                </p>

                <h4 class="mt-4">Nom du Directeur Général</h4>
                <span>Directeur Général - SISTI GROUP</span>
            </div>
        </div>

    </div>
</div>
<!-- Mot du Directeur Général End -->

    <!-- Dernières Actualités Start -->
    <div class="blog py-5">
        <div class="container">
            <div class="section-header text-center">
                <p>Actualités & Événements</p>
                <h2>Dernières Nouvelles</h2>
            </div>
            <div class="row">
                @foreach($actualites as $actualite)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="blog-item">
                        <div class="blog-img">
                            <img src="{{ asset($actualite['image']) }}" alt="{{ $actualite['title'] }}">
                        </div>
                        <div class="blog-title">
                            <h3>{{ $actualite['title'] }}</h3>
                            <a class="btn" href="{{ route('actualites', $actualite['id']) }}">+</a>
                        </div>
                        <div class="blog-meta">
                            <p>Par <a href="#">{{ $actualite['author'] }}</a></p>
                            <p>Le {{ $actualite['date'] }}</p>
                        </div>
                        <div class="blog-text">
                            <p>{{ Str::limit($actualite['excerpt'], 100) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('actualites') }}" class="btn btn-primary">Voir Toutes les Actualités</a>
            </div>
        </div>
    </div>
    <!-- Dernières Actualités End -->





          <!-- Testimonial Start -->

<!-- Testimonial End -->

@endsection

@push('scripts')
<script>
    // Initialisation du carousel
    $(document).ready(function(){
        $('#carousel').carousel();

        // Compteurs animés
        $('.counter').counterUp({
            delay: 10,
            time: 2000
        });
    });
</script>
<script>

function reveal() {

    var reveals = document.querySelectorAll(".reveal, .reveal-left, .reveal-right, .reveal-zoom");

    for (var i = 0; i < reveals.length; i++) {

        var windowHeight = window.innerHeight;

        var elementTop = reveals[i].getBoundingClientRect().top;

        var elementVisible = 100;

        if (elementTop < windowHeight - elementVisible) {

            reveals[i].classList.add("active");

        }

    }

}

window.addEventListener("scroll", reveal);
function revealTimeline(){

    var reveals = document.querySelectorAll(".reveal-left, .reveal-right, .reveal-title");

    for(var i = 0; i < reveals.length; i++){

        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        var elementVisible = 120;

        if(elementTop < windowHeight - elementVisible){
            reveals[i].classList.add("active");
        }

    }

}

window.addEventListener("scroll", revealTimeline);

</script>
@endpush
