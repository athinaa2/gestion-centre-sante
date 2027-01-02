@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', $room->exists ? 'Modifier la salle' : 'Nouvelle salle')

@section('content')
    @include('admin.partials.tabs')

    <h1>{{ $room->exists ? 'Modifier la salle' : 'Nouvelle salle' }}</h1>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card stack" method="POST" action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}">
        @csrf
        @if ($room->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nom</label>
        <input id="name" name="name" value="{{ old('name', $room->name) }}" maxlength="120" required>
        </div>

        <div class="field">
            <label for="device_type">Type d’appareil</label>
        <select id="device_type" name="device_type" required>
            @foreach (\App\Models\Room::DEVICE_TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('device_type', $room->device_type) == $value)>{{ $label }}</option>
            @endforeach
        </select>
        </div>

        <div class="field">
            <label for="service_id">Service</label>
        <select id="service_id" name="service_id" required>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected(old('service_id', $room->service_id) == $service->id)>{{ $service->name }}</option>
            @endforeach
        </select>
        </div>

        <div class="field">
            <label for="status">État</label>
        <select id="status" name="status" required>
            @foreach (\App\Models\Room::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $room->status) == $value)>{{ $label }}</option>
            @endforeach
        </select>
        </div>

        <button class="btn btn--primary" type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('admin.rooms.index') }}">Retour à la liste</a></p>
@endsection
