@extends('layouts.master')

@section('title', 'Tableau de bord - SISTI')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Bienvenue, <strong>{{ $user->first_name ?? $user->name }}</strong> !
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-user fa-3x text-primary mb-3"></i>
                                    <h5>Mon Profil</h5>
                                    <p>Gérez vos informations personnelles</p>
                                    <a href="{{ route('profile.show') }}" class="btn btn-primary">Voir mon profil</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="card border-secondary">
                                <div class="card-body text-center">
                                    <i class="fas fa-briefcase fa-3x text-secondary mb-3"></i>
                                    <h5>Recrutement</h5>
                                    <p>Consulter les offres et postuler</p>
                                    <a href="{{ route('recrutement') }}" class="btn btn-secondary">Voir les offres</a>
                                </div>
                            </div>
                        </div>

                        @if($user->isAdmin())
                        <div class="col-md-4 mb-4">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                                    <h5>Utilisateurs</h5>
                                    <p>{{ $totalUsers }} utilisateur(s)</p>
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-success">Gérer les utilisateurs</a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($user->isAdmin())
                        <div class="col-md-4 mb-4">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-graduation-cap fa-3x text-warning mb-3"></i>
                                    <h5>Formations</h5>
                                    <p>Ajout, édition, médias, filtres</p>
                                    <a href="{{ route('admin.formations.index') }}" class="btn btn-warning">Gérer les formations</a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($user->isAdmin())
                        <div class="col-md-4 mb-4">
                            <div class="card border-dark">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-tie fa-3x text-dark mb-3"></i>
                                    <h5>Admin Recrutement</h5>
                                    <p>{{ $adminNotificationsCount }} nouvelle(s) notification(s)</p>
                                    <a href="{{ route('admin.recrutement.offres.index') }}" class="btn btn-dark">Gérer les offres</a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-md-4 mb-4">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-cog fa-3x text-info mb-3"></i>
                                    <h5>Paramètres</h5>
                                    <p>Modifiez vos préférences</p>
                                    <a href="{{ route('profile.edit') }}" class="btn btn-info">Paramètres</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <h5>Informations de compte</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <tbody>
                                        <tr>
                                            <th>Nom d'utilisateur</th>
                                            <td>{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Rôle</th>
                                            <td>
                                                @if($user->role === 'admin')
                                                    <span class="badge bg-danger">Administrateur</span>
                                                @elseif($user->role === 'moderator')
                                                    <span class="badge bg-warning">Modérateur</span>
                                                @else
                                                    <span class="badge bg-info">Utilisateur</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Centre d'intérêt</th>
                                            <td>
                                                @switch($user->interest)
                                                    @case('etudes') Études & Conseil @break
                                                    @case('genie') Génie Rural & BTP @break
                                                    @case('audits') Audits & Gestion @break
                                                    @case('formations') Formations @break
                                                    @case('informatique') Systèmes Informatiques @break
                                                    @default Non spécifié
                                                @endswitch
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Date d'inscription</th>
                                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Dernière connexion</th>
                                            <td>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
