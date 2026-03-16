@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Superheroes List</h1>
    <a href="{{ route('superheroes.create') }}" class="btn btn-primary">Add Superhero</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Hero Name</th>
            <th>Real Name</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($superheroes as $superhero)
            <tr>
                <td>{{ $superhero->id }}</td>
                <td>{{ $superhero->hero_name }}</td>
                <td>{{ $superhero->real_name }}</td>
                <td>
                    <img src="{{ $superhero->photo_url }}" alt="{{ $superhero->hero_name }}" width="100">
                </td>
                <td class="d-flex gap-2">
                    <a href="{{ route('superheroes.show', $superhero->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('superheroes.edit', $superhero->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('superheroes.destroy', $superhero->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No superheroes registered.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection