<!-- Footer Start -->
<div class="wave-divider">
    <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
        <path d="M0,80 C240,20 480,0 720,40 960,80 1200,60 1440,20 L1440,100 L0,100 Z"
              fill="#052659"></path>
    </svg>
</div>

<div class="footer wow fadeIn" data-wow-delay="0.3s"  >
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="footer-contact">
                    <h2>Coordonnées</h2>
                    <p><i class="fa fa-map-marker-alt"></i>Carré EL 72 GBODJO Rue HECM, Maison AHOUANDJINOU, Abomey-Calavi – Bénin</p>
                    <p><i class="fa fa-phone-alt"></i>+229 01 95 84 77 12 (Appel/WhatsApp)</p>
                    <p><i class="fa fa-phone-alt"></i>+229 01 97 62 82 52</p>
                    <p><i class="fa fa-envelope"></i>sisti.groupe@gmail.com</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="footer-link">
                    <h2>Pays d'Implantation</h2>
                    <a href="#"><i class="fas fa-map-marker-alt mr-2"></i>Bénin</a>
                    <a href="#"><i class="fas fa-map-marker-alt mr-2"></i>Guinée Conakry</a>
                    <a href="#"><i class="fas fa-map-marker-alt mr-2"></i>Cameroun</a>
                    <a href="#"><i class="fas fa-map-marker-alt mr-2"></i>Mali</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="footer-link">
                    <h2>Liens Utiles</h2>
                    <a href="{{ route('presentation') }}">Présentation</a>
                    <a href="{{ route('equipe') }}">L'Équipe</a>
                    <a href="{{ route('actualites') }}">Actualités</a>
                    <a href="{{ route('formation') }}">Formation</a>
                    <a href="{{ route('recrutement') }}">Recrutement</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="newsletter">
                    <h2>Newsletter</h2>
                    <p>
                        Abonnez-vous à notre newsletter pour recevoir les dernières actualités et offres.
                    </p>
                    <div class="form">
                        <input class="form-control" placeholder="Votre email" >
                        <button class="btn">S'abonner</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container footer-menu">
        <div class="f-menu">
            <a href="#">Mentions légales</a>
            <a href="#">Politique de confidentialité</a>
            <a href="#">Cookies</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
    </div>
    <div class="container copyright">
        <div class="row">
            <div class="col-md-6">
                <p>&copy; {{ date('Y') }} <a href="{{ route('home') }}">SISTI Group</a>, Tous droits réservés.</p>
            </div>
            <div class="col-md-6 text-right">
                <p>Développé avec <i class="fas fa-heart text-danger"></i> pour l'excellence</p>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->
