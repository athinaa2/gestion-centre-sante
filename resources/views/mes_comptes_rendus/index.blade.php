@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => 0])
@section('title', 'Mon dossier médical')
@section('subtitle', 'Lecture seule, visible uniquement par vous.')

@section('content')
    @include('f4.liens-patient')

    <style>.f4-ligne { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .7rem 0; border-bottom: 1px solid #e6f1f8; }</style>

    <div class="grid grid--2" style="align-items: start">
        <section class="card">
            <h2>Comptes rendus</h2>
            @forelse ($rapports as $rapport)
                @php($m = $medecins->get($rapport->doctor_id))
                <div class="f4-ligne">
                    <div>
                        <a href="{{ route('mes-comptes-rendus.show', $rapport->appointment_id) }}">{{ $rapport->examen }}</a><br>
                        <small>{{ \Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y') }} · Dr. {{ $m?->last_name }} {{ $m?->first_name }}</small>
                    </div>
                    <a class="btn btn--sm btn--outline" href="{{ route('pdf.compte-rendu', $rapport->appointment_id) }}" aria-label="Télécharger le compte rendu en PDF">↓ PDF</a>
                </div>
            @empty
                <p>Aucun compte rendu disponible pour le moment.</p>
            @endforelse
        </section>

        <section class="card">
            <h2>Ordonnances</h2>
            @forelse ($ordonnances as $o)
                @php($m = $medecins->get($o->doctor_id))
                <div class="f4-ligne">
                    <div>
                        {{ $o->type }}<br>
                        <small>{{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y') }} · Dr. {{ $m?->last_name }} {{ $m?->first_name }}</small>
                    </div>
                    <a class="btn btn--sm btn--outline" href="{{ route('pdf.ordonnance', $o->id) }}" aria-label="Télécharger l’ordonnance en PDF">↓ PDF</a>
                </div>
            @empty
                <p>Aucune ordonnance pour le moment.</p>
            @endforelse
        </section>
    </div>
@endsection
