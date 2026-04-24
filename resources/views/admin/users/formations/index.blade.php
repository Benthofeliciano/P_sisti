@extends('layouts.master')

@section('title', 'Gestion des formations - SISTI')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-graduation-cap mr-2"></i>Gestion des formations</h4>
            <div>
                <a href="{{ route('admin.formations.export.csv', request()->query()) }}" class="btn btn-success btn-sm mr-2">
                    <i class="fas fa-file-csv mr-1"></i>Exporter CSV
                </a>
                <a href="{{ route('admin.formations.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus mr-1"></i>Nouvelle formation
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('admin.formations.index') }}" class="mb-3">
                <div class="form-row">
                    <div class="col-md-3 mb-2">
                        <input type="text" name="q" class="form-control" placeholder="Recherche..." value="{{ request('q') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="statut" class="form-control">
                            <option value="">Tous statuts</option>
                            <option value="en_cours" @selected(request('statut') === 'en_cours')>En cours</option>
                            <option value="suspendue" @selected(request('statut') === 'suspendue')>Suspendue</option>
                            <option value="terminee" @selected(request('statut') === 'terminee')>Terminée</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="number" name="annee" class="form-control" placeholder="Année" value="{{ request('annee') }}">
                    </div>
                    <div class="col-md-1 mb-2">
                        <input type="number" min="1" max="12" name="mois" class="form-control" placeholder="Mois" value="{{ request('mois') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="number" name="periode_jours" class="form-control" placeholder="Période (jours)" value="{{ request('periode_jours') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                    </div>
                    <div class="col-md-2 mb-2 d-flex">
                        <button class="btn btn-primary mr-2" type="submit">Filtrer</button>
                        <a href="{{ route('admin.formations.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Niveau</th>
                            <th>Statut</th>
                            <th>Prix</th>
                            <th>Médias</th>
                            <th>Créée le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($formations as $formation)
                            <tr>
                                <td>{{ $formation->id }}</td>
                                <td>{{ $formation->titre }}</td>
                                <td>{{ $formation->categorie }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $formation->niveau)) }}</td>
                                <td>
                                    @if($formation->statut === 'en_cours')
                                        <span class="badge badge-success">En cours</span>
                                    @elseif($formation->statut === 'suspendue')
                                        <span class="badge badge-warning">Suspendue</span>
                                    @else
                                        <span class="badge badge-secondary">Terminée</span>
                                    @endif
                                </td>
                                <td>
                                    @if($formation->prix_type === 'gratuit')
                                        Gratuit
                                    @else
                                        {{ number_format((float) $formation->prix, 0, ',', ' ') }} FCFA
                                    @endif
                                </td>
                                <td><span class="badge badge-info">{{ $formation->medias->count() }}</span></td>
                                <td>{{ $formation->created_at?->format('d/m/Y') }}</td>
                                <td class="d-flex">
                                    <a href="{{ route('admin.formations.show', $formation) }}" class="btn btn-info btn-sm mr-1"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.formations.edit', $formation) }}" class="btn btn-warning btn-sm mr-1"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST" onsubmit="return confirm('Supprimer cette formation ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">Aucune formation trouvée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $formations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
