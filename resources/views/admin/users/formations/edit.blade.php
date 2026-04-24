@extends('layouts.master')

@section('title', 'Modifier une formation - SISTI')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-warning">
            <h4 class="mb-0"><i class="fas fa-edit mr-2"></i>Modifier la formation</h4>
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

            <form action="{{ route('admin.formations.update', $formation) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.formations._form', ['formation' => $formation])
            </form>
        </div>
    </div>
</div>
@endsection
