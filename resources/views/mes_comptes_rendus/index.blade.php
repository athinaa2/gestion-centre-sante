@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => 0])
@section('title', 'Mes comptes rendus')
@section('subtitle', 'Vos résultats validés, visibles uniquement par vous.')

@section('content')
    @include('f4.liens-patient')

    @forelse ($rapports as $rapport)
        <section class="card stack">
            <h2>{{ $rapport->examen }}</h2>
            <p>{{ \Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y') }}</p>
            <div class="btn-row">
                <a class="btn btn--sm btn--primary" href="{{ route('mes-comptes-rendus.show', $rapport->appointment_id) }}">Consulter</a>
            </div>
        </section>
    @empty
        <section class="card"><p>Aucun compte rendu disponible pour le moment.</p></section>
    @endforelse
@endsection
