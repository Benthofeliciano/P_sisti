@extends('layouts.master')

@section('title', 'Audits & Gestion - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Audits & Gestion</h1>
    <p class="lead">Nous aidons les organisations à renforcer leur performance, leur conformité et leur gouvernance grâce à des audits orientés résultats.</p>

    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Audits proposés</h5>
                    <ul class="mb-0">
                        <li>Audit organisationnel et institutionnel</li>
                        <li>Audit interne et contrôle des procédures</li>
                        <li>Audit financier et analyse des risques</li>
                        <li>Évaluation de projets et programmes</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Valeur ajoutée</h5>
                    <ul class="mb-0">
                        <li>Plans d'amélioration pragmatiques</li>
                        <li>Réduction des non-conformités</li>
                        <li>Optimisation des coûts opérationnels</li>
                        <li>Meilleure prise de décision managériale</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Programmer un audit</a>
</div>
@endsection
