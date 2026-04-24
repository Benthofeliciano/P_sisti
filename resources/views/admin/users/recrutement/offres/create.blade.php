@extends('layouts.master')

@section('title', 'Créer une offre')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Créer une offre d'emploi</h4>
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
            <form action="{{ route('admin.recrutement.offres.store') }}" method="POST">
                @csrf
                @include('admin.recrutement.offres._form')
                <button class="btn btn-success" type="submit">Créer</button>
                <a href="{{ route('admin.recrutement.offres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
