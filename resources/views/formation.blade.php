@extends('layouts.master')

@section('title', 'Mon Profil - SISTI')

@section('content')
@php($user = auth()->user())

@if(!$user)
<div class="container py-5">
    <div class="alert alert-warning">
        Vous devez être connecté pour accéder à cette page.
        <a href="{{ route('login') }}" class="btn btn-sm btn-primary ml-2">Se connecter</a>
    </div>
</div>
@else
<div class="container py-5">
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img src="{{ $user->avatar_url }}" alt="Avatar"
                         class="rounded-circle img-fluid" style="width: 150px;">
                    <h5 class="my-3">{{ $user->full_name }}</h5>
                    <p class="text-muted mb-1">{{ $user->role == 'admin' ? 'Administrateur' : 'Membre' }}</p>
                    <p class="text-muted mb-4">{{ $user->city ?? 'Non spécifié' }}, {{ $user->country ?? 'Non spécifié' }}</p>
                    <div class="d-flex justify-content-center mb-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Modifier le profil
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Statistiques</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Date d'inscription
                            <span>{{ $user->created_at->format('d/m/Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Dernière connexion
                            <span>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Statut
                            <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                                {{ $user->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Informations personnelles</h5>
                    <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Nom complet</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">{{ $user->full_name }}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Email</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Téléphone</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">{{ $user->phone ?? 'Non spécifié' }}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Adresse</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">{{ $user->address ?? 'Non spécifiée' }}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Ville/Pays</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">
                                {{ $user->city ?? 'Non spécifié' }}, {{ $user->country ?? 'Non spécifié' }}
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <p class="mb-0">Centre d'intérêt</p>
                        </div>
                        <div class="col-sm-9">
                            <p class="text-muted mb-0">
                                @switch($user->interest)
                                    @case('etudes') Études & Conseil @break
                                    @case('genie') Génie Rural & BTP @break
                                    @case('audits') Audits & Gestion @break
                                    @case('formations') Formations @break
                                    @case('informatique') Systèmes Informatiques @break
                                    @default Non spécifié
                                @endswitch
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">À propos de moi</h5>
                    <p class="card-text">{{ $user->bio ?? 'Pas de bio disponible.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
