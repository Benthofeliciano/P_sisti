@extends('layouts.master')

@section('title', 'Détail formation - SISTI')

@section('content')
<div class="container py-4">
    <div class="card mb-3">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-graduation-cap mr-2"></i>{{ $formation->titre }}</h4>
            <div>
                <a href="{{ route('admin.formations.edit', $formation) }}" class="btn btn-warning btn-sm">Modifier</a>
                <a href="{{ route('admin.formations.index') }}" class="btn btn-light btn-sm">Retour</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <p><strong>Catégorie:</strong> {{ $formation->categorie }}</p>
            <p><strong>Niveau:</strong> {{ ucfirst($formation->niveau) }}</p>
            <p><strong>Durée:</strong> {{ $formation->duree }}</p>
            <p><strong>Statut:</strong> {{ str_replace('_', ' ', ucfirst($formation->statut)) }}</p>
            <p><strong>Prix:</strong> {{ $formation->prix_type === 'gratuit' ? 'Gratuit' : number_format((float) $formation->prix, 0, ',', ' ') . ' FCFA' }}</p>
            <p><strong>Formateur:</strong> {{ $formation->formateur_nom ?: ($formation->formateur?->name ?? 'Non défini') }}</p>
            <p><strong>Description:</strong><br>{{ $formation->description ?: 'Aucune description.' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-photo-video mr-2"></i>Médias liés</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($formation->medias as $media)
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-2 h-100 bg-light">
                            @if($media->type === 'image')
                                <img src="{{ asset('storage/' . $media->path) }}" alt="{{ $media->original_name }}" class="img-fluid mb-2">
                            @elseif($media->type === 'video')
                                <video controls class="w-100 mb-2">
                                    <source src="{{ asset('storage/' . $media->path) }}" type="{{ $media->mime_type }}">
                                </video>
                            @else
                                <p class="mb-2"><i class="fas fa-file mr-1"></i>{{ $media->original_name }}</p>
                            @endif

                            <p class="small text-muted mb-2">
                                Type: {{ ucfirst($media->type) }}<br>
                                Taille: {{ number_format($media->size / 1024, 1, ',', ' ') }} KB
                            </p>
                            <a class="btn btn-sm btn-outline-primary mb-2" href="{{ asset('storage/' . $media->path) }}" target="_blank">Ouvrir</a>
                            <form action="{{ route('admin.formations.medias.destroy', [$formation, $media]) }}" method="POST" onsubmit="return confirm('Supprimer ce média ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Aucun média associé pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
