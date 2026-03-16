@extends('layouts.app')

@section('content')
<h1 class="mb-4">Edit Superhero</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Real Name</label>
        <input type="text" name="real_name" class="form-control" value="{{ old('real_name', $superhero->real_name) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Hero Name</label>
        <input type="text" name="hero_name" class="form-control" value="{{ old('hero_name', $superhero->hero_name) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Photo URL</label>
        <input type="text" name="photo_url" class="form-control" value="{{ old('photo_url', $superhero->photo_url) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Additional Information</label>
        <textarea name="additional_info" class="form-control" rows="5">{{ old('additional_info', $superhero->additional_info) }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection