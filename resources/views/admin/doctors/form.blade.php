@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', $doctor->exists ? 'Modifier un médecin' : 'Ajouter un médecin')

@section('content')
    @include('admin.partials.tabs')

    <h1>{{ $doctor->exists ? 'Modifier un médecin' : 'Ajouter un médecin' }}</h1>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card stack" method="POST" action="{{ $doctor->exists ? route('admin.doctors.update', $doctor) : route('admin.doctors.store') }}">
        @csrf
        @if ($doctor->exists)
            @method('PUT')
            <p>{{ $doctor->name }}</p>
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
            <label for="specialty_id">Spécialité</label>
        <select id="specialty_id" name="specialty_id" required>
            @foreach ($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected(old('specialty_id', $doctor->specialty_id) == $specialty->id)>{{ $specialty->name }}</option>
            @endforeach
        </select>
        </div>

        <button class="btn btn--primary" type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.doctors.index') }}">Retour à la liste</a></p>
@endsection
