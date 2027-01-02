@extends('layouts.dashboard', ['role' => 'doctor'])

@section('title', 'Demandes')

@section('content')
    <h1>Demandes</h1>
    <p class="muted">Approuvez, reportez ou refusez (avec justification).</p>

    <nav class="btn-row" aria-label="Filtrer les demandes">
        @foreach (['pending' => 'En attente', 'confirmed' => 'Confirmées', 'postponed' => 'Reportées', 'refused' => 'Refusées', 'all' => 'Toutes'] as $value => $label)
            <a @class(['btn', 'btn--sm', 'btn--primary' => $status === $value, 'btn--outline' => $status !== $value])
               href="{{ route('doctor.requests', ['status' => $value]) }}">{{ $label }}</a>
        @endforeach
    </nav>

    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif

    @forelse ($appointments as $appointment)
        <article class="card">
            <h2>{{ $appointment->patient->user->first_name }} {{ $appointment->patient->user->last_name }} · {{ $appointment->examType->name }}</h2>
            <p>{{ $appointment->starts_at->format('d/m/Y · H:i') }} · Motif : {{ $appointment->reason ?: 'non précisé' }}</p>
            <p><span class="tag">{{ \App\Models\Appointment::STATUSES[$appointment->status] }}</span></p>

            @if ($appointment->status === 'pending')
                <form method="POST" action="{{ route('doctor.requests.update', $appointment) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn--primary btn--sm" type="submit" name="decision" value="approve">Approuver</button>
                </form>
                <details>
                    <summary>Reporter ou refuser</summary>
                    <form class="stack" method="POST" action="{{ route('doctor.requests.update', $appointment) }}">
                        @csrf @method('PATCH')
                        <div class="field">
                            <label for="justification{{ $appointment->id }}">Justification (obligatoire)</label>
                            <textarea id="justification{{ $appointment->id }}" name="justification" rows="2" maxlength="255" required></textarea>
                        </div>
                        <div class="field">
                            <label for="starts{{ $appointment->id }}">Nouvelle date (pour un report)</label>
                            <input id="starts{{ $appointment->id }}" type="datetime-local" name="starts_at">
                        </div>
                        <div class="btn-row">
                            <button class="btn btn--outline btn--sm" type="submit" name="decision" value="postpone">Reporter</button>
                            <button class="btn btn--danger-outline btn--sm" type="submit" name="decision" value="refuse">Refuser</button>
                        </div>
                    </form>
                </details>
            @endif
        </article>
    @empty
        <p class="card">Aucune demande.</p>
    @endforelse

    <div class="btn-row">
        @if ($appointments->previousPageUrl())<a class="btn btn--outline btn--sm" href="{{ $appointments->previousPageUrl() }}">Précédent</a>@endif
        @if ($appointments->nextPageUrl())<a class="btn btn--outline btn--sm" href="{{ $appointments->nextPageUrl() }}">Suivant</a>@endif
    </div>
@endsection
