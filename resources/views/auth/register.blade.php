@extends('auth.auth')

@section('title', 'Inscription - SISTI')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3><i class="fas fa-user-plus me-2"></i>Créer un Compte</h3>
                </div>
                <div class="card-body p-5">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">Prénom</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                       id="first_name" name="first_name" value="{{ old('first_name') }}"
                                       placeholder="Votre prénom">
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Nom</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                       id="last_name" name="last_name" value="{{ old('last_name') }}"
                                       placeholder="Votre nom">
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}" required
                                   placeholder="Votre nom d'utilisateur">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}" required
                                   placeholder="votre@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required
                                       placeholder="Minimum 8 caractères">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirmation</label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required
                                       placeholder="Retapez votre mot de passe">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone (optionnel)</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                   id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="Votre numéro de téléphone">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="interest" class="form-label">Centre d'intérêt principal</label>
                            <select class="form-select @error('interest') is-invalid @enderror"
                                    id="interest" name="interest">
                                <option value="">Sélectionnez votre intérêt</option>
                                <option value="etudes" {{ old('interest') == 'etudes' ? 'selected' : '' }}>Études & Conseil</option>
                                <option value="genie" {{ old('interest') == 'genie' ? 'selected' : '' }}>Génie Rural & BTP</option>
                                <option value="audits" {{ old('interest') == 'audits' ? 'selected' : '' }}>Audits & Gestion</option>
                                <option value="formations" {{ old('interest') == 'formations' ? 'selected' : '' }}>Formations</option>
                                <option value="informatique" {{ old('interest') == 'informatique' ? 'selected' : '' }}>Systèmes Informatiques</option>
                            </select>
                            @error('interest')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Type de compte</label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role">
                                <option value="" {{ old('role') === null || old('role') === '' ? 'selected' : '' }}>Utilisateur (par défaut)</option>
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Utilisateur</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrateur</option>
                            </select>
                            <small class="form-text text-muted">Si aucun choix n'est fait, le compte sera créé en utilisateur simple.</small>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="admin_access_code" class="form-label">Code d'accès admin (si Administrateur)</label>
                            <input type="password" class="form-control @error('admin_access_code') is-invalid @enderror"
                                   id="admin_access_code" name="admin_access_code"
                                   placeholder="Entrer le code admin">
                            <small class="form-text text-muted">Requis uniquement pour créer un compte administrateur.</small>
                            @error('admin_access_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror"
                                   id="terms" name="terms" required {{ old('terms') ? 'checked' : '' }}>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="{{ route('terms') }}" target="_blank">conditions d'utilisation</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Créer mon compte
                        </button>

                        <div class="text-center mt-4">
                            <p class="mb-2">Déjà inscrit ?</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
