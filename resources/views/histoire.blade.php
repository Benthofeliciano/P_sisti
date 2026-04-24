@extends('layouts.master')

@section('title', 'Histoire - SISTI GROUP')

@section('content')

<div class="container py-5">
    <h1 class="text-center mb-5">Histoire du SISTI GROUP</h1>

    <p class="text-center mb-5">
        L’histoire du Groupe SISTI s’inscrit dans une trajectoire de plus de
        <strong>25 années d’expertise</strong>, marquée par une évolution institutionnelle
        progressive et une expansion régionale maîtrisée.
    </p>

    <div class="timeline">

        <div class="timeline-item">
            <div class="timeline-date">1996</div>
            <div class="timeline-content">
                <h4>Création du BECG</h4>
                <p>
                    Fondation du Bureau d’Études Comptables et de Gestion (BECG),
                    spécialisé en conseil, gestion et formation des entreprises au Bénin.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2008</div>
            <div class="timeline-content">
                <h4>Naissance de SISTI SARL</h4>
                <p>
                    Création officielle de SISTI SARL à la suite de la réorganisation
                    du BECG, conformément aux exigences réglementaires de l’État béninois.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2014</div>
            <div class="timeline-content">
                <h4>Implantation en Guinée</h4>
                <p>
                    Ouverture de la première représentation internationale,
                    marquant le début de l’expansion régionale du Groupe.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2016 - 2018</div>
            <div class="timeline-content">
                <h4>Extension au Cameroun et au Mali</h4>
                <p>
                    Déploiement des activités en Afrique centrale et sahélienne
                    à travers des équipes locales et des partenariats stratégiques.
                </p>
            </div>
        </div>

        <div class="timeline-item">
            <div class="timeline-date">2024</div>
            <div class="timeline-content">
                <h4>Transformation Numérique</h4>
                <p>
                    Lancement de la plateforme numérique SISTI pour améliorer
                    l’accessibilité, la gestion des projets et la relation client.
                </p>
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
    width: 2px;
    background: #0d6efd;
    top: 0;
    bottom: 0;
}
.timeline-item {
    margin-bottom: 50px;
    position: relative;
}
.timeline-date {
    background: #0d6efd;
    color: #fff;
    padding: 6px 15px;
    border-radius: 20px;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}
.timeline-content {
    width: 45%;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
}
.timeline-item:nth-child(odd) .timeline-content {
    margin-left: 55%;
}
.timeline-item:nth-child(even) .timeline-content {
    margin-right: 55%;
}
</style>

@endsection
