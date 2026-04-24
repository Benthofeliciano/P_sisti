@extends('layouts.master')

@section('title', 'Micro-finances & Services Financiers - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Micro-finances & Services Financiers</h1>
    <p class="lead">Nous accompagnons les institutions et entreprises dans la structuration, la sécurisation et la croissance de leurs activités financières.</p>

    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Conseil stratégique</h5>
                    <p class="mb-0">Développement de produits financiers adaptés aux marchés locaux et planification de croissance.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Gestion des risques</h5>
                    <p class="mb-0">Renforcement des mécanismes de contrôle, scoring client et qualité du portefeuille.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Performance opérationnelle</h5>
                    <p class="mb-0">Optimisation des processus de crédit, recouvrement et reporting financier.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-light border mt-3">
        <strong>Résultat attendu :</strong> une meilleure rentabilité, une conformité renforcée et une relation client durable.
    </div>
    <a href="{{ route('contact') }}" class="btn btn-primary">Parler à un expert financier</a>
</div>
@endsection
