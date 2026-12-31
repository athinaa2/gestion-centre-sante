@extends('layouts.app')

@section('title', $specialty->exists ? 'Modifier la spécialité' : 'Nouvelle spécialité')

@section('content')
    <h1>{{ $specialty->exists ? 'Modifier la spécialité' : 'Nouvelle spécialité' }}</h1>

    <form method="POST" action="{{ $specialty->exists ? route('admin.specialties.update', $specialty) : route('admin.specialties.store') }}">
        @csrf
        @if ($specialty->exists)
            @method('PUT')
        @endif

        <label for="name">Nom</label>
        <input id="name" name="name" value="{{ old('name', $specialty->name) }}" maxlength="120" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.specialties.index') }}">Retour à la liste</a></p>
@endsection
