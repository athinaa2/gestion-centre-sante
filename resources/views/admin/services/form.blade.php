@extends('layouts.app')

@section('title', $service->exists ? 'Modifier le service' : 'Nouveau service')

@section('content')
    <h1>{{ $service->exists ? 'Modifier le service' : 'Nouveau service' }}</h1>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif

        <label for="name">Nom</label>
        <input id="name" name="name" value="{{ old('name', $service->name) }}" maxlength="120" required>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.services.index') }}">Retour à la liste</a></p>
@endsection
