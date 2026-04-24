@extends('auth.auth')

@section('title', 'Connexion - SISTI')

@section('content')
<div class="auth-form">
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="fas fa-sign-in-alt me-2"></i> Connexion
            </h3>
        </div>

        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group input-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email"
                           placeholder="Adresse email" required>
                </div>

                <div class="form-group input-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" name="password"
                           placeholder="Mot de passe" required>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i>
                    Se connecter
                </button>

                <div class="text-center mt-4">
                    <p>Pas encore de compte ?</p>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus"></i>
                        Créer un compte
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
