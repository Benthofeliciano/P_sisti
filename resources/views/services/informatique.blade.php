@extends('layouts.master')

@section('title', 'Systèmes Informatiques, Réseaux & Télécom - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Systèmes Informatiques, Réseaux & Télécom</h1>
    <p class="lead">Nous concevons et déployons des infrastructures numériques fiables, sécurisées et évolutives.</p>

    <div class="row mt-4">
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Services techniques</h5>
                    <ul class="mb-0">
                        <li>Audit et cartographie du SI</li>
                        <li>Conception et déploiement réseau</li>
                        <li>Administration serveurs et postes</li>
                        <li>Sécurisation des accès et sauvegardes</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Accompagnement métier</h5>
                    <ul class="mb-0">
                        <li>Digitalisation des processus</li>
                        <li>Support et maintenance préventive</li>
                        <li>Formation des équipes utilisateurs</li>
                        <li>Plan de continuité d'activité</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Demander un audit informatique</a>
</div>
@endsection
