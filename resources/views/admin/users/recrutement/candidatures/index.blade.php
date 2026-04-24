@extends('layouts.master')

@section('title', 'Admin Recrutement - Candidatures')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Candidatures reçues</h4>
            <a href="{{ route('admin.recrutement.offres.index') }}" class="btn btn-light btn-sm">Retour aux offres</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Offre</th>
                            <th>Candidat</th>
                            <th>Email</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidatures as $candidature)
                            <tr>
                                <td>{{ $candidature->offre?->titre ?: '-' }}</td>
                                <td>{{ $candidature->nom }}</td>
                                <td>{{ $candidature->email }}</td>
                                <td>
                                    <form action="{{ route('admin.recrutement.candidatures.statut', $candidature) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="statut" class="form-control form-control-sm" onchange="this.form.submit()">
                                            <option value="en_attente" @selected($candidature->statut === 'en_attente')>En attente</option>
                                            <option value="retenu" @selected($candidature->statut === 'retenu')>Retenu</option>
                                            <option value="rejete" @selected($candidature->statut === 'rejete')>Rejete</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $candidature->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="d-flex">
                                    <a class="btn btn-info btn-sm mr-1" href="{{ route('admin.recrutement.candidatures.show', $candidature) }}">Voir</a>
                                    <form action="{{ route('admin.recrutement.candidatures.destroy', $candidature) }}" method="POST" onsubmit="return confirm('Supprimer cette candidature ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Aucune candidature.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $candidatures->links() }}
        </div>
    </div>
</div>
@endsection
