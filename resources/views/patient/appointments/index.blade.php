@extends('layouts.dashboard', ['role' => 'patient'])

@section('title', 'Mes rendez-vous')

@section('content')
    <h1>Mes rendez-vous</h1>
    <p class="muted">Annulation possible jusqu’à {{ $hours }} h avant l’examen. Au-delà, contactez le centre.</p>

    <nav class="btn-row" aria-label="Filtrer par statut">
        @foreach (['' => 'Tous'] + \App\Models\Appointment::STATUSES as $value => $label)
            <a @class(['btn', 'btn--sm', 'btn--primary' => (string) $status === $value, 'btn--outline' => (string) $status !== $value])
               href="{{ route('patient.appointments.index', $value ? ['status' => $value] : []) }}">{{ $label }}</a>
        @endforeach
    </nav>

    @include('partials.history-filters', ['action' => route('patient.appointments.index')])

    @error('appointment')
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror

    <div class="card">
        <x-data-table caption="Mes rendez-vous" :columns="['Date et heure', 'Examen', 'Médecin', 'Statut', 'Action']">
            @forelse ($appointments as $appointment)
                <tr>
                    <th scope="row">{{ $appointment->starts_at->format('d/m/Y · H:i') }}</th>
                    <td>{{ $appointment->examType->name }}</td>
                    <td>Dr. {{ $appointment->doctor->name }}</td>
                    <td><span class="tag">{{ \App\Models\Appointment::STATUSES[$appointment->status] }}</span></td>
                    <td>
                        @if ($appointment->status_justification)
                            <p>Justification : {{ $appointment->status_justification }}</p>
                        @endif
                        @if ($appointment->status === 'postponed')
                            <form method="POST" action="{{ route('patient.appointments.accept', $appointment) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn--primary btn--sm" type="submit">Accepter la date</button>
                            </form>
                        @endif
                        @if ($appointment->isCancellable($hours))
                            <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn--danger-outline btn--sm" type="submit">Annuler</button>
                            </form>
                        @elseif (in_array($appointment->status, ['pending', 'confirmed', 'postponed']))
                            <span class="muted">Annulation impossible</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun rendez-vous.</td></tr>
            @endforelse
        </x-data-table>
    </div>

    <div class="btn-row">
        @if ($appointments->previousPageUrl())<a class="btn btn--outline btn--sm" href="{{ $appointments->previousPageUrl() }}">Précédent</a>@endif
        @if ($appointments->nextPageUrl())<a class="btn btn--outline btn--sm" href="{{ $appointments->nextPageUrl() }}">Suivant</a>@endif
    </div>
@endsection
