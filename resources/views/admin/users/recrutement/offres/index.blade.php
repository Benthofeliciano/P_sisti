@extends('layouts.master')

@section('title', 'Admin Recrutement - Offres')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Gestion des offres</h4>
            <a href="{{ route('admin.recrutement.offres.create') }}" class="btn btn-light btn-sm">Nouvelle offre</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="mb-3">
                <a href="{{ route('admin.recrutement.candidatures.index') }}" class="btn btn-outline-primary btn-sm">Voir les candidatures</a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Lieu</th>
                            <th>Type</th>
                            <th>Active</th>
                            <th>Candidatures</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($offres as $offre)
                            <tr>
                                <td>{{ $offre->titre }}</td>
                                <td>{{ $offre->lieu ?: '-' }}</td>
                                <td>{{ $offre->type_contrat ?: '-' }}</td>
                                <td>{!! $offre->is_active ? '<span class="badge badge-success">Oui</span>' : '<span class="badge badge-secondary">Non</span>' !!}</td>
                                <td>{{ $offre->candidatures_count }}</td>
                                <td class="d-flex">
                                    <a class="btn btn-sm btn-warning mr-1" href="{{ route('admin.recrutement.offres.edit', $offre) }}">Modifier</a>
                                    <form action="{{ route('admin.recrutement.offres.destroy', $offre) }}" method="POST" onsubmit="return confirm('Supprimer cette offre ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Aucune offre.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $offres->links() }}
        </div>
    </div>
</div>
@endsection
