@extends('layouts.master')

@section('title', 'Offres de recrutement - SISTI')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Offres de recrutement</h2>
        @auth
            <span class="badge badge-success p-2">Connecté : vous pouvez postuler</span>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Connectez-vous pour postuler</a>
        @endauth
    </div>

    <div class="row">
        @forelse($offres as $offre)
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>{{ $offre->titre }}</h5>
                        <p class="mb-1"><strong>Lieu :</strong> {{ $offre->lieu ?: 'Non précisé' }}</p>
                        <p class="mb-1"><strong>Contrat :</strong> {{ $offre->type_contrat ?: 'Non précisé' }}</p>
                        <p class="mb-1"><strong>Salaire :</strong> {{ $offre->salaire ?: 'Non précisé' }}</p>
                        <p class="text-muted">{{ \Illuminate\Support\Str::limit($offre->description, 120) }}</p>
                        <a href="{{ route('recrutement.offres.show', $offre) }}" class="btn btn-outline-primary btn-sm">Voir et postuler</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Aucune offre active pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
