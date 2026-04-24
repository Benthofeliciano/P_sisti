@extends('layouts.master')

@section('title', 'Postuler - ' . $offre->titre)

@section('content')
<div class="container py-5">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $offre->titre }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Lieu :</strong> {{ $offre->lieu ?: 'Non précisé' }}</p>
            <p><strong>Type :</strong> {{ $offre->type_contrat ?: 'Non précisé' }}</p>
            <p><strong>Salaire :</strong> {{ $offre->salaire ?: 'Non précisé' }}</p>
            <p><strong>Date limite :</strong> {{ $offre->date_limite?->format('d/m/Y') ?: 'Non précisée' }}</p>
            <hr>
            <p>{{ $offre->description }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Envoyer votre candidature</h5>
        </div>
        <div class="card-body">
            @auth
                <form action="{{ route('recrutement.offres.postuler', $offre) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nom complet</label>
                            <input type="text" class="form-control" name="nom" value="{{ old('nom', auth()->user()->full_name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Téléphone</label>
                            <input type="text" class="form-control" name="telephone" value="{{ old('telephone', auth()->user()->phone) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>CV (PDF, DOC, DOCX)</label>
                            <input type="file" class="form-control" name="cv" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="4">{{ old('message') }}</textarea>
                    </div>
                    <button class="btn btn-success" type="submit">Envoyer ma candidature</button>
                    <a href="{{ route('recrutement') }}" class="btn btn-secondary">Retour</a>
                </form>
            @else
                <div class="alert alert-warning mb-0">
                    Vous devez <a href="{{ route('login') }}">vous connecter</a> pour postuler.
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
