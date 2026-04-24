@extends('layouts.master')

@section('title', 'Ajouter une formation - SISTI')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="fas fa-plus mr-2"></i>Nouvelle formation</h4>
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

            <form action="{{ route('admin.formations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.formations._form')
            </form>
        </div>
    </div>
</div>
@endsection
