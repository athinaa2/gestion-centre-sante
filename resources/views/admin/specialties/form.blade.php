@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', $specialty->exists ? 'Modifier la spécialité' : 'Nouvelle spécialité')

@section('content')
    @include('admin.partials.tabs')

    <h1>{{ $specialty->exists ? 'Modifier la spécialité' : 'Nouvelle spécialité' }}</h1>

    <form class="card form-card stack" method="POST" action="{{ $specialty->exists ? route('admin.specialties.update', $specialty) : route('admin.specialties.store') }}">
        @csrf
        @if ($specialty->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nom</label>
        <input id="name" name="name" value="{{ old('name', $specialty->name) }}" maxlength="120" required>
        </div>
        @error('name')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror

        <button class="btn btn--primary" type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.specialties.index') }}">Retour à la liste</a></p>
@endsection
