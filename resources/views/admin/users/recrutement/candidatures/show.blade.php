@extends('layouts.master')

@section('title', 'Détail candidature')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Détail candidature</h4>
            <a href="{{ route('admin.recrutement.candidatures.index') }}" class="btn btn-light btn-sm">Retour</a>
        </div>
        <div class="card-body">
            <p><strong>Offre :</strong> {{ $candidature->offre?->titre ?: '-' }}</p>
            <p><strong>Nom :</strong> {{ $candidature->nom }}</p>
            <p><strong>Email :</strong> {{ $candidature->email }}</p>
            <p><strong>Téléphone :</strong> {{ $candidature->telephone ?: 'Non renseigné' }}</p>
            <p><strong>Statut :</strong> {{ ucfirst(str_replace('_', ' ', $candidature->statut)) }}</p>
            <p><strong>Message :</strong><br>{{ $candidature->message ?: 'Aucun message.' }}</p>
            <p><strong>CV :</strong>
                <a href="{{ asset('storage/' . $candidature->cv_path) }}" class="btn btn-outline-primary btn-sm" target="_blank">Télécharger / Ouvrir</a>
            </p>
        </div>
    </div>
</div>
@endsection
