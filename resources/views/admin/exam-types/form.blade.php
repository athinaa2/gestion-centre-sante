@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', $exam_type->exists ? 'Modifier l’examen' : 'Nouvel examen')

@section('content')
    @include('admin.partials.tabs')

    <h1>{{ $exam_type->exists ? 'Modifier l’examen' : 'Nouvel examen' }}</h1>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card stack" method="POST" action="{{ $exam_type->exists ? route('admin.exam-types.update', $exam_type) : route('admin.exam-types.store') }}">
        @csrf
        @if ($exam_type->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nom</label>
        <input id="name" name="name" value="{{ old('name', $exam_type->name) }}" maxlength="120" required>
        </div>

        <div class="field">
            <label for="duration_minutes">Durée (minutes)</label>
        <input id="duration_minutes" type="number" min="5" max="480" name="duration_minutes" value="{{ old('duration_minutes', $exam_type->duration_minutes) }}" required>
        </div>

        <div class="field">
            <label for="preparation">Préparation</label>
        <textarea id="preparation" name="preparation" rows="3" maxlength="2000">{{ old('preparation', $exam_type->preparation) }}</textarea>
        </div>

        <div class="field">
            <label for="specialty_id">Spécialité requise</label>
        <select id="specialty_id" name="specialty_id" required>
            @foreach ($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected(old('specialty_id', $exam_type->specialty_id) == $specialty->id)>{{ $specialty->name }}</option>
            @endforeach
        </select>
        </div>

        <div class="field">
            <label for="device_type">Type de salle requis</label>
        <select id="device_type" name="device_type" required>
            @foreach (\App\Models\Room::DEVICE_TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('device_type', $exam_type->device_type) == $value)>{{ $label }}</option>
            @endforeach
        </select>
        </div>

        <div class="field">
            <label for="is_active">Disponible à la réservation</label>
        <select id="is_active" name="is_active" required>
            @foreach ([1 => 'Oui', 0 => 'Non'] as $value => $label)
                <option value="{{ $value }}" @selected(old('is_active', (int) ($exam_type->is_active ?? true)) == $value)>{{ $label }}</option>
            @endforeach
        </select>
        </div>

        <button class="btn btn--primary" type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.exam-types.index') }}">Retour à la liste</a></p>
@endsection
