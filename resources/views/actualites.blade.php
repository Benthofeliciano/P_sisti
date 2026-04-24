@extends('layouts.master')

@section('title', 'Actualités - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Actualités</h1>

    <div class="row">
        @foreach($actualites as $actualite)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100">
                <img src="{{ asset($actualite['image']) }}" class="card-img-top" alt="{{ $actualite['titre'] }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $actualite['titre'] }}</h5>
                    <p class="card-text">{{ $actualite['resume'] }}</p>
                    <p class="text-muted small">{{ $actualite['date'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@php
$actualites = [
    [
        'titre' => 'Nouveau Projet d\'Irrigation',
        'image' => 'img/blog-1.jpg',
        'resume' => 'Lancement d\'un nouveau projet d\'irrigation au nord du Bénin',
        'date' => '15 Mars 2024'
    ],
    [
        'titre' => 'Séminaire International',
        'image' => 'img/blog-2.jpg',
        'resume' => 'Participation au séminaire international sur le développement durable',
        'date' => '10 Mars 2024'
    ],
    [
        'titre' => 'Formation Certifiante',
        'image' => 'img/blog-3.jpg',
        'resume' => 'Nouvelle formation certifiante en gestion de projets disponible',
        'date' => '5 Mars 2024'
    ]
];
@endphp
