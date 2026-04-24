@extends('layouts.master')

@section('title', 'Contact - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Contactez-nous</h1>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Coordonnées</h3>

                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt text-primary mr-2"></i>
                            <strong>Siège Social :</strong><br>
                            Carré EL 72 GBODJO Rue HECM, Maison AHOUANDJINOU<br>
                            Abomey-Calavi – Bénin
                        </p>

                        <p><i class="fas fa-phone text-primary mr-2"></i>
                            <strong>Téléphone :</strong><br>
                            +229 95 84 77 12 (Appel et WhatsApp)<br>
                            +229 97 62 82 52
                        </p>

                        <p><i class="fas fa-envelope text-primary mr-2"></i>
                            <strong>Email :</strong><br>
                            sisti.groupe@gmail.com
                        </p>

                        <p><i class="fas fa-globe-africa text-primary mr-2"></i>
                            <strong>Implantations :</strong><br>
                            Bénin • Guinée Conakry • Cameroun • Mali
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Formulaire de contact</h3>

                    <form action="{{ route('contact') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nom">Nom complet *</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone">
                        </div>

                        <div class="form-group">
                            <label for="sujet">Sujet *</label>
                            <select class="form-control" id="sujet" name="sujet" required>
                                <option value="">Sélectionnez un sujet</option>
                                <option value="demande-devis">Demande de devis</option>
                                <option value="information">Demande d'information</option>
                                <option value="formation">Inscription formation</option>
                                <option value="recrutement">Candidature</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane mr-2"></i>Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
