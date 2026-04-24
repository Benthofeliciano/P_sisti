@extends('layouts.master')

@section('title', 'Modifier une offre')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Modifier l'offre</h4>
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
            <form action="{{ route('admin.recrutement.offres.update', $offre) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.recrutement.offres._form', ['offre' => $offre])
                <button class="btn btn-warning" type="submit">Mettre à jour</button>
                <a href="{{ route('admin.recrutement.offres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
