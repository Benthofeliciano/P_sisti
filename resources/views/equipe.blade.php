@extends('layouts.master')

@section('title', 'L\'Équipe - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Notre Équipe</h1>

    <div class="row">
        @foreach($membres as $membre)
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="team-item text-center">
                <div class="team-img mb-3">
                    <img src="{{ asset($membre['photo']) }}" alt="{{ $membre['nom'] }}" class="rounded-circle" width="150" height="150">
                </div>
                <div class="team-text">
                    <h4>{{ $membre['nom'] }}</h4>
                    <p class="text-muted">{{ $membre['poste'] }}</p>
                    <p class="small">{{ $membre['description'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

@php
$membres = [
    [
        'nom' => 'Dr. Ahmed Diallo',
        'poste' => 'Directeur Général',
        'photo' => 'img/team-1.jpg',
        'description' => '25 ans d\'expérience en gestion de projets'
    ],
    [
        'nom' => 'Mariam Traoré',
        'poste' => 'Responsable Génie Rural',
        'photo' => 'img/team-2.jpg',
        'description' => 'Spécialiste en aménagement rural'
    ],
    [
        'nom' => 'Jean Koffi',
        'poste' => 'Directeur Financier',
        'photo' => 'img/team-3.jpg',
        'description' => 'Expert en audit et gestion financière'
    ],
    [
        'nom' => 'Fatou Sow',
        'poste' => 'Responsable Formation',
        'photo' => 'img/team-4.jpg',
        'description' => 'Formatrice certifiée avec 15 ans d\'expérience'
    ]
];
@endphp
