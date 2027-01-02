@extends('layouts.dashboard', ['role' => 'patient'])

@section('title', 'Demande de rendez-vous')

@section('content')
    <h1>Demande de rendez-vous</h1>
    <p class="muted">Choisissez l’examen, le médecin et la date, puis affichez les créneaux.</p>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form class="card form-card" method="GET" action="{{ route('patient.appointments.create') }}">
        <div class="form-row">
            <div class="field">
                <label for="exam_type_id">Examen</label>
                <select id="exam_type_id" name="exam_type_id" required>
                    @foreach ($exams as $item)
                        <option value="{{ $item->id }}" @selected($exam?->id === $item->id)>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="doctor_id">Médecin</label>
                <select id="doctor_id" name="doctor_id">
                    <option value="">À choisir</option>
                    @foreach ($doctors as $item)
                        <option value="{{ $item->id }}" @selected($doctor?->id === $item->id)>Dr. {{ $item->name }} ({{ $item->specialty->name }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="field">
            <label for="date">Date souhaitée</label>
            <input id="date" type="date" name="date" value="{{ $date }}" min="{{ now()->format('Y-m-d') }}">
        </div>
        <button class="btn btn--outline" type="submit">Voir les créneaux</button>
    </form>

    @if ($exam)
        <div class="card">
            <h2>Récapitulatif</h2>
            <p>{{ $exam->name }} · {{ $exam->duration_minutes }} min</p>
            <p class="muted">Préparation : {{ $exam->preparation ?: 'aucune préparation particulière.' }}</p>
        </div>
    @endif

    @if ($slots !== null)
        <form class="card form-card" method="POST" action="{{ route('patient.appointments.store') }}">
            @csrf
            <input type="hidden" name="exam_type_id" value="{{ $exam->id }}">
            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">

            <fieldset>
                <legend>Heure souhaitée</legend>
                <div class="btn-row">
                    @forelse ($slots as $slot)
                        <label class="check">
                            <input type="radio" name="starts_at" value="{{ $slot['start']->format('Y-m-d H:i') }}" required @disabled(! $slot['room_id'])>
                            @if ($slot['room_id'])
                                {{ $slot['start']->format('H:i') }}
                            @else
                                <s>{{ $slot['start']->format('H:i') }}</s><span class="visually-hidden"> indisponible</span>
                            @endif
                        </label>
                    @empty
                        <p>Aucun créneau ce jour-là. Essayez une autre date.</p>
                    @endforelse
                </div>
            </fieldset>

            <div class="field">
                <label for="reason">Motif</label>
                <textarea id="reason" name="reason" rows="3" maxlength="255">{{ old('reason') }}</textarea>
            </div>
            <button class="btn btn--primary" type="submit">Envoyer la demande</button>
        </form>
    @endif
@endsection
