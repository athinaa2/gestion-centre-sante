@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => $nonLues])
@section('title', 'Tableau de bord')
@section('subtitle', 'Bonjour '.auth()->user()->first_name.', voici le résumé de votre espace.')

@section('content')
    <style>
        .tp { display: grid; grid-template-columns: minmax(0, 220fr) minmax(0, 375fr) minmax(0, 269fr); gap: 1.25rem; align-items: start; }
        .tp > .card { margin: 0; align-content: start; border-radius: 28px; padding: 1.5rem; }
        .tp-stats { display: grid; gap: 1.25rem; }
        .tp-stats .stat-card { display: flex; align-items: center; gap: .75rem; min-height: 110px; margin: 0; padding: .9rem 1.1rem; border-radius: 28px; }
        .tp-stats .stat-card__icon { display: grid; place-items: center; flex: none; width: 48px; height: 48px; border-radius: 14px; background: #e6f1f8; color: #2d6cbe; }
        .tp-stats .stat-card__icon svg { width: 1.25rem; height: 1.25rem; }
        .tp-stats .stat-card__value { margin: 0; font-family: 'Newsreader', Georgia, serif; font-size: 2.2rem; font-weight: 600; line-height: 1.05; color: #1e3a5f; }
        .tp-stats .stat-card__label { margin: 0; font-size: .875rem; line-height: 1.35; }
        .tp h3 { margin: 0 0 1rem; font-size: 1.3rem; }
        .tp-examen { display: flex; justify-content: space-between; align-items: center; gap: .75rem; margin: 0 0 .25rem; font-size: 1.5rem; font-weight: 700; color: #1e3a5f; }
        .tp-examen .badge { font-size: .8rem; }
        .tp-ligne { margin: 0 0 .15rem; }
        .tp-prep { margin: 1rem 0 0; padding: .9rem 1rem; border-radius: 14px; background: #e6f1f8; font-size: .875rem; }
        .tp-actions { display: flex; flex-wrap: wrap; gap: .8rem; margin-top: 1.25rem; }
        .tp-btn { display: inline-block; padding: .65rem 1.4rem; border: 1.5px solid #1f4e8c; border-radius: 999px; background: transparent; color: #1f4e8c; font: 700 .9rem/1.4 var(--font-body); text-decoration: none; cursor: pointer; }
        .tp-btn--danger { border-color: #a52a2a; color: #a52a2a; }
        .tp-notif { position: relative; padding: .7rem 0 .7rem 1.5rem; border-bottom: 1px solid #e6f1f8; line-height: 1.35; margin: 0; }
        .tp-notif small { display: block; font-size: .85rem; opacity: .8; }
        .tp-notif--nouveau::before { content: ''; position: absolute; left: 0; top: 50%; width: 10px; height: 10px; margin-top: -5px; border-radius: 50%; background: #2d6cbe; }
        .tp-banniere { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; justify-self: center; width: min(100%, 740px); margin-top: 1.5rem; padding: .9rem 1.5rem .9rem 2rem; border-radius: 999px; background: linear-gradient(90deg, #3573ba, #1e4e8c); }
        .tp-banniere h3, .tp-banniere p { color: #fff !important; margin: 0; }
        .tp-banniere .tp-btn { border-color: #fff; background: #fff; }
        @media (max-width: 1100px) {
            .tp { grid-template-columns: minmax(0, 1fr); }
            .tp-banniere { margin-top: 0; padding: 1rem 1.25rem; border-radius: 24px; }
        }
    </style>

    @php
        $titres = [
            'confirmation' => 'Rendez-vous confirmé', 'reminder' => 'Rappel', 'report_ready' => 'Compte rendu disponible',
            'cancellation' => 'Rendez-vous annulé', 'postponement' => 'Rendez-vous reporté', 'slot_free' => 'Créneau libéré',
        ];
        $mesRendezVous = Route::has('patient.appointments.index') ? route('patient.appointments.index') : '#';
    @endphp

    <div class="tp">
        <div class="tp-stats">
            <x-stat-card icon="calendar-plus" :value="$confirmes" label="Rendez-vous à venir" />
            <x-stat-card icon="list" :value="$enAttente" label="En attente de confirmation" />
            <x-stat-card icon="document" :value="$comptesRendus" label="Comptes rendus disponibles" />
        </div>

        <section class="card">
            <h3>Prochain rendez-vous</h3>
            @if ($prochain)
                <p class="tp-examen">{{ $prochain->examen }} <x-badge :status="$prochain->status === 'confirmed' ? 'Confirmé' : 'En attente'" /></p>
                <p class="tp-ligne">Dr. {{ $prochain->last_name }} {{ $prochain->first_name }} · {{ $prochain->salle }}</p>
                <p class="tp-ligne"><strong>{{ \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::parse($prochain->starts_at)->locale('fr')->isoFormat('ddd D MMM YYYY [à] HH:mm')) }}</strong></p>
                @if ($prochain->preparation)
                    <p class="tp-prep">Préparation : {{ $prochain->preparation }}</p>
                @endif
                <div class="tp-actions">
                    <a class="tp-btn" href="{{ $mesRendezVous }}">Voir le détail</a>
                    {{-- L'annulation appartient à F2 : on ouvre la liste des rendez-vous --}}
                    <a class="tp-btn tp-btn--danger" href="{{ $mesRendezVous }}">Annuler</a>
                </div>
            @else
                <p>Aucun rendez-vous à venir.</p>
            @endif
        </section>

        <section class="card">
            <h3>Notifications récentes</h3>
            @forelse ($notifications as $notification)
                @php $titre = $titres[$notification->type] ?? 'Notification'; @endphp
                <p @class(['tp-notif', 'tp-notif--nouveau' => ! $notification->read_at])>
                    {{ $titre }}
                    @if ($notification->message !== $titre)
                        <small>{{ $notification->message }}</small>
                    @endif
                </p>
            @empty
                <p>Aucune notification.</p>
            @endforelse
            <div class="tp-actions">
                <a class="tp-btn" href="{{ Route::has('notifications.index') ? route('notifications.index') : '#' }}">Tout voir</a>
            </div>
        </section>

        <section class="tp-banniere">
            <div>
                <h3>Un nouvel examen à programmer ?</h3>
                <p>Choisissez un médecin et un créneau en quelques clics.</p>
            </div>
            <a class="tp-btn" href="{{ Route::has('patient.appointments.create') ? route('patient.appointments.create') : '#' }}">Prendre rendez-vous</a>
        </section>
    </div>
@endsection
