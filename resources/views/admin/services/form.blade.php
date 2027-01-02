@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', $service->exists ? 'Modifier le service' : 'Nouveau service')

@section('content')
    @include('admin.partials.tabs')

    <h1>{{ $service->exists ? 'Modifier le service' : 'Nouveau service' }}</h1>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card stack" method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nom</label>
        <input id="name" name="name" value="{{ old('name', $service->name) }}" maxlength="120" required>
        </div>

        <button class="btn btn--primary" type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.services.index') }}">Retour à la liste</a></p>
@endsection
