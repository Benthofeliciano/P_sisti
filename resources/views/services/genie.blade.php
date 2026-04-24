@extends('layouts.master')

@section('title', 'Génie Rural & BTP - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Génie Rural & BTP</h1>
    <p class="lead">SISTI intervient sur la conception, la supervision et l'optimisation des projets d'infrastructure rurale et urbaine.</p>

    <div class="row mt-4">
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Études techniques</h5>
                    <p class="mb-0">Avant-projets, dimensionnements, plans d'exécution et cahiers des charges adaptés au contexte local.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Suivi et contrôle</h5>
                    <p class="mb-0">Suivi de chantier, contrôle qualité, vérification des délais et conformité des ouvrages.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Assistance maîtrise d'ouvrage</h5>
                    <p class="mb-0">Appui dans la gouvernance du projet, la gestion des risques et la réception des travaux.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h5>Domaines d'intervention</h5>
        <ul>
            <li>Aménagement hydro-agricole et pistes rurales</li>
            <li>Bâtiments administratifs, scolaires et sanitaires</li>
            <li>Ouvrages hydrauliques et assainissement</li>
            <li>Réhabilitation et maintenance d'infrastructures</li>
        </ul>
        <a href="{{ route('contact') }}" class="btn btn-primary">Parler de votre projet BTP</a>
    </div>
</div>
@endsection
