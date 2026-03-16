@extends('layouts.app')

@section('content')
<h1 class="mb-4">Superhero Details</h1>

<div class="card">
    <div class="card-body">
        <h3>{{ $superhero->hero_name }}</h3>
        <p><strong>Real Name:</strong> {{ $superhero->real_name }}</p>
        <p><strong>Additional Information:</strong> {{ $superhero->additional_info }}</p>
        <p><strong>Photo:</strong></p>
        <img src="{{ $superhero->photo_url }}" alt="{{ $superhero->hero_name }}" width="250">
        <div class="mt-3">
            <a href="{{ route('superheroes.edit', $superhero->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection