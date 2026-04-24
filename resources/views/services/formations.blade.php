@extends('layouts.master')

@section('title', 'Formations - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Nos Formations</h1>
    <p class="text-center lead mb-4">Des parcours orientés terrain pour développer rapidement des compétences utiles en entreprise et en projet.</p>

    <div class="row">
        @foreach($formations as $formation)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ $formation['titre'] }}</h4>
                </div>
                <div class="card-body">
                    <p><strong>Durée :</strong> {{ $formation['duree'] }}</p>
                    <p><strong>Niveau :</strong> {{ $formation['niveau'] }}</p>
                    <p>{{ $formation['description'] }}</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-block">S'inscrire</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <h5>Notre approche pédagogique</h5>
            <ul class="mb-3">
                <li>Cas pratiques inspirés de situations réelles</li>
                <li>Supports de cours remis aux participants</li>
                <li>Évaluation des acquis en fin de session</li>
                <li>Possibilité de formation sur mesure en intra-entreprise</li>
            </ul>
            <a href="{{ route('contact') }}" class="btn btn-outline-primary">Demander une formation personnalisée</a>
        </div>
    </div>
</div>
@endsection

@php
$formations = [
    [
        'titre' => 'Gestion de Projets',
        'duree' => '5 jours',
        'niveau' => 'Intermédiaire',
        'description' => 'Maîtrisez les méthodologies de gestion de projets'
    ],
    [
        'titre' => 'Audit Interne',
        'duree' => '3 jours',
        'niveau' => 'Avancé',
        'description' => 'Techniques d\'audit et de contrôle interne'
    ],
    [
        'titre' => 'Génie Rural',
        'duree' => '4 jours',
        'niveau' => 'Débutant',
        'description' => 'Bases du génie rural et aménagement'
    ],
    [
        'titre' => 'Communication Professionnelle',
        'duree' => '2 jours',
        'niveau' => 'Tous niveaux',
        'description' => 'Améliorez votre communication en entreprise'
    ],
    [
        'titre' => 'Systèmes Informatiques',
        'duree' => '5 jours',
        'niveau' => 'Intermédiaire',
        'description' => 'Administration systèmes et réseaux'
    ],
    [
        'titre' => 'Gestion Financière',
        'duree' => '3 jours',
        'niveau' => 'Intermédiaire',
        'description' => 'Principes de gestion financière pour PME'
    ]
];
@endphp
