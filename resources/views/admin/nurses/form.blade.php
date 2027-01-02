@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', $nurse->exists ? 'Modifier un infirmier' : 'Ajouter un infirmier')

@section('content')
    @include('admin.partials.tabs')

    <h1>{{ $nurse->exists ? 'Modifier un infirmier' : 'Ajouter un infirmier' }}</h1>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card stack" method="POST" action="{{ $nurse->exists ? route('admin.nurses.update', $nurse) : route('admin.nurses.store') }}">
        @csrf
        @if ($nurse->exists)
            @method('PUT')
            <p>{{ $nurse->name }}</p>
        @else
            <div class="field">
                <label for="user_id">Compte</label>
            <select id="user_id" name="user_id" required>
                @forelse ($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->first_name }} {{ $user->last_name }} ({{ $user->email }})</option>
                @empty
                    <option value="">Aucun compte disponible</option>
                @endforelse
            </select>
            </div>
        @endif

        <div class="field">
            <label for="service_id">Service</label>
        <select id="service_id" name="service_id" required>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected(old('service_id', $nurse->service_id) == $service->id)>{{ $service->name }}</option>
            @endforeach
        </select>
        </div>

        <button class="btn btn--primary" type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.nurses.index') }}">Retour à la liste</a></p>
@endsection
