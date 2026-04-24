@extends('layouts.master')

@section('title', 'Assistance Administrative & GRH - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Assistance Administrative & GRH</h1>
    <p class="lead">Nous accompagnons les structures dans la professionnalisation de leur administration et la gestion efficace de leurs ressources humaines.</p>

    <div class="row mt-4">
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Volet administratif</h5>
                    <ul class="mb-0">
                        <li>Mise en place de procédures administratives</li>
                        <li>Organisation documentaire et archivage</li>
                        <li>Appui à la rédaction de documents officiels</li>
                        <li>Digitalisation des flux administratifs</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Volet GRH</h5>
                    <ul class="mb-0">
                        <li>Recrutement et intégration du personnel</li>
                        <li>Référentiels de postes et évaluations</li>
                        <li>Plans de formation et développement des compétences</li>
                        <li>Gestion de la performance et climat social</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Demander un appui administratif</a>
</div>
@endsection
