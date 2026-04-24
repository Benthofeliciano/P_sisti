@extends('layouts.master')

@section('title', 'Détail utilisateur - SISTI')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-user me-2"></i>Détail utilisateur</h4>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">Retour</a>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>Nom d'utilisateur:</strong> {{ $user->name }}</p>
            <p><strong>Nom complet:</strong> {{ $user->full_name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Rôle:</strong> {{ $user->role }}</p>
            <p><strong>Statut:</strong> {{ $user->is_active ? 'Actif' : 'Inactif' }}</p>
            <p><strong>Téléphone:</strong> {{ $user->phone ?: 'Non renseigné' }}</p>
            <p><strong>Date d'inscription:</strong> {{ $user->created_at?->format('d/m/Y H:i') }}</p>
            <p><strong>Dernière connexion:</strong> {{ $user->last_login_at?->format('d/m/Y H:i') ?: 'Jamais' }}</p>
        </div>
    </div>
</div>
@endsection
