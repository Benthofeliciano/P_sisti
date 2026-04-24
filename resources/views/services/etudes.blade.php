@extends('layouts.master')

@section('title', 'Études & Conseil - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Études & Conseil</h1>
    <p class="lead">Nous accompagnons les organisations publiques et privées dans la définition, l'analyse et la mise en oeuvre de projets à fort impact.</p>

    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Nos prestations clés</h5>
                    <ul class="mb-0">
                        <li>Études de faisabilité technique, économique et sociale</li>
                        <li>Diagnostic institutionnel et organisationnel</li>
                        <li>Planification stratégique et opérationnelle</li>
                        <li>Montage de projets et recherche de financements</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Livrables fournis</h5>
                    <ul class="mb-0">
                        <li>Rapports d'étude détaillés et exécutifs</li>
                        <li>Cadres logiques et plans d'action</li>
                        <li>Budgets prévisionnels et chronogrammes</li>
                        <li>Indicateurs de performance et outils de suivi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5>Pourquoi choisir SISTI ?</h5>
            <p class="mb-2">Notre équipe combine expertise sectorielle, rigueur méthodologique et connaissance terrain pour sécuriser vos décisions stratégiques.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary">Demander un accompagnement</a>
        </div>
    </div>
</div>
@endsection
