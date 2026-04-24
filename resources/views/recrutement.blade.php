@extends('layouts.master')

@section('title', 'Recrutement - SISTI')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Recrutement</h1>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="card-title">Postes à pourvoir</h3>

                    @foreach($postes as $poste)
                    <div class="poste-item border-bottom pb-3 mb-3">
                        <h4>{{ $poste['titre'] }}</h4>
                        <p><strong>Lieu :</strong> {{ $poste['lieu'] }}</p>
                        <p><strong>Type :</strong> {{ $poste['type'] }}</p>
                        <p>{{ $poste['description'] }}</p>
                        <a href="{{ route('contact') }}" class="btn btn-primary">Postuler</a>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Déposez votre candidature spontanée</h3>
                    <p>Vous ne trouvez pas de poste correspondant à votre profil ? Envoyez-nous votre candidature spontanée.</p>
                    <a href="{{ route('contact') }}" class="btn btn-success">Envoyer une candidature</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@php
$postes = [
    [
        'titre' => 'Ingénieur Génie Rural',
        'lieu' => 'Bénin',
        'type' => 'CDI',
        'description' => 'Nous recherchons un ingénieur en génie rural pour nos projets d\'infrastructure.'
    ],
    [
        'titre' => 'Consultant en Audit',
        'lieu' => 'Cameroun',
        'type' => 'Consultant',
        'description' => 'Expert en audit organisationnel pour accompagner nos clients.'
    ],
    [
        'titre' => 'Formateur en Management',
        'lieu' => 'Guinée Conakry',
        'type' => 'CDD',
        'description' => 'Formateur expérimenté pour nos programmes de formation en management.'
    ]
];
@endphp
