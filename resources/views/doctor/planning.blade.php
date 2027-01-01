@extends('layouts.dashboard', ['role' => 'doctor'])

@section('title', 'Mon planning')

@section('content')
    <h1>Mon planning</h1>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card" method="POST" action="{{ route('doctor.planning.update') }}">
        @csrf
        @method('PUT')
        <h2>Horaires de consultation</h2>

        @foreach ([1 => 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $n => $day)
            @php $slot = $hours->get($n); @endphp
            <fieldset class="form-row">
                <legend class="visually-hidden">{{ $day }}</legend>
                <label class="check">
                    <input type="checkbox" name="days[{{ $n }}][open]" value="1" @checked($slot)> {{ $day }}
                </label>
                <div class="form-row">
                    <div class="field">
                        <label for="start{{ $n }}">De</label>
                        <input id="start{{ $n }}" type="time" name="days[{{ $n }}][start]" value="{{ substr($slot?->start_time ?? '08:30', 0, 5) }}">
                    </div>
                    <div class="field">
                        <label for="end{{ $n }}">À</label>
                        <input id="end{{ $n }}" type="time" name="days[{{ $n }}][end]" value="{{ substr($slot?->end_time ?? '17:00', 0, 5) }}">
                    </div>
                </div>
            </fieldset>
        @endforeach

        <button class="btn btn--primary" type="submit">Enregistrer le planning</button>
    </form>

    <div class="card">
        <x-data-table caption="Congés et indisponibilités" :columns="['Motif', 'Du', 'Au', 'Action']">
            @forelse ($periods as $period)
                <tr>
                    <th scope="row">{{ $period->reason ?? 'Indisponibilité' }}</th>
                    <td>{{ $period->starts_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $period->ends_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('doctor.unavailabilities.destroy', $period) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger-outline btn--sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune période prévue.</td></tr>
            @endforelse
        </x-data-table>
    </div>

    <form class="card form-card" method="POST" action="{{ route('doctor.unavailabilities.store') }}">
        @csrf
        <h2>Ajouter une période</h2>
        <div class="field">
            <label for="reason">Motif (facultatif)</label>
            <input id="reason" name="reason" maxlength="255">
        </div>
        <div class="form-row">
            <div class="field">
                <label for="starts_at">Du</label>
                <input id="starts_at" type="datetime-local" name="starts_at" required>
            </div>
            <div class="field">
                <label for="ends_at">Au</label>
                <input id="ends_at" type="datetime-local" name="ends_at" required>
            </div>
        </div>
        <button class="btn btn--primary" type="submit">Ajouter</button>
    </form>
@endsection
