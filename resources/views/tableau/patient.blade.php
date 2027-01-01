@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => 0])
@section('title', 'Tableau de bord')
@section('subtitle', 'Bonjour '.auth()->user()->first_name.', voici le résumé de votre espace.')

@section('content')
    <div class="grid grid--3">
        <x-stat-card icon="calendar-plus" :value="$confirmes" label="Rendez-vous à venir" />
        <x-stat-card icon="list" :value="$enAttente" label="En attente de confirmation" />
        <x-stat-card icon="document" :value="$comptesRendus" label="Comptes rendus disponibles" />
    </div>

    <div class="grid grid--2" style="align-items: start">
        <section class="card stack">
            <h2>Prochain rendez-vous</h2>
            @if ($prochain)
                <h3>{{ $prochain->examen }} <x-badge :status="$prochain->status === 'confirmed' ? 'Confirmé' : 'En attente'" /></h3>
                <p>Dr. {{ $prochain->last_name }} {{ $prochain->first_name }} · {{ $prochain->salle }}<br>
                    <strong>{{ \Carbon\Carbon::parse($prochain->starts_at)->locale('fr')->isoFormat('ddd D MMM YYYY [à] HH:mm') }}</strong></p>
                @if ($prochain->preparation)
                    <x-alert type="info">Préparation : {{ $prochain->preparation }}</x-alert>
                @endif
            @else
                <p>Aucun rendez-vous à venir.</p>
            @endif
        </section>

        <section class="card stack">
            <h2>Notifications récentes</h2>
            @forelse ($notifications as $notification)
                <p>{{ $notification->message }}</p>
            @empty
                <p>Aucune notification.</p>
            @endforelse
        </section>
    </div>

    <section class="card stack">
        <h2>Mes documents</h2>
        <div class="btn-row">
            <a class="btn btn--primary" href="{{ route('mes-comptes-rendus.index') }}">Mon dossier</a>
            <a class="btn btn--outline" href="{{ route('mes-ordonnances') }}">Mes ordonnances</a>
            <a class="btn btn--outline" href="{{ route('pieces-jointes.index') }}">Joindre une ordonnance</a>
            @if (Route::has('patient.appointments.create'))
                <a class="btn btn--outline" href="{{ route('patient.appointments.create') }}">Prendre rendez-vous</a>
            @endif
        </div>
    </section>
@endsection
