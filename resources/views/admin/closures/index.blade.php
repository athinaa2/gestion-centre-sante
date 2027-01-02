@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', 'Fermetures et maintenance')

@section('content')
    <h1>Fermetures et maintenance</h1>

    <div class="card">
        <x-data-table caption="Périodes à venir" :columns="['Motif', 'Du', 'Au', 'Concerne', 'Action']">
            @forelse ($closures as $closure)
                <tr>
                    <th scope="row">{{ $closure->reason }}</th>
                    <td>{{ $closure->starts_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $closure->ends_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $closure->room?->name ?? 'Tout le centre' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.closures.destroy', $closure) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger-outline btn--sm" type="submit">Supprimer<span class="visually-hidden"> {{ $closure->reason }}</span></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune période prévue.</td></tr>
            @endforelse
        </x-data-table>
    </div>

    <form class="card form-card" method="POST" action="{{ route('admin.closures.store') }}">
        @csrf
        <h2>Ajouter une période</h2>
        @if ($errors->any())
            <p class="field-error" role="alert">{{ $errors->first() }}</p>
        @endif

        <div class="field">
            <label for="reason">Motif</label>
            <input id="reason" name="reason" value="{{ old('reason') }}" maxlength="255" required>
        </div>
        <div class="form-row">
            <div class="field">
                <label for="starts_at">Du</label>
                <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required>
            </div>
            <div class="field">
                <label for="ends_at">Au</label>
                <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" required>
            </div>
        </div>
        <div class="field">
            <label for="room_id">Concerne</label>
            <select id="room_id" name="room_id">
                <option value="">Tout le centre</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn--primary" type="submit">Ajouter</button>
    </form>
@endsection
