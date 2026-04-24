@extends('layouts.master')

@section('title', 'Modifier utilisateur - SISTI')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-warning">
            <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i>Modifier utilisateur</h4>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom d'utilisateur</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rôle</label>
                        <select class="form-control" name="role" required>
                            <option value="user" @selected(old('role', $user->role) === 'user')>Utilisateur</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                            <option value="moderator" @selected(old('role', $user->role) === 'moderator')>Modérateur</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Statut</label>
                        <select class="form-control" name="is_active" required>
                            <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Actif</option>
                            <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Inactif</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-warning" type="submit">Mettre à jour</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
