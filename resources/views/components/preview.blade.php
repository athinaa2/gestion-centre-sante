{{-- PAGE DE TEST TEMPORAIRE (à supprimer) : montre le layout et les composants. /dev/apercu?role=doctor --}}
@extends('layouts.dashboard', ['role' => request('role', 'patient')])
@section('title', 'Aperçu du socle')
@section('subtitle', 'Layout, composants et données factices.')

@php
    $chips = [
        ['label' => 'Tous', 'value' => 'all', 'count' => 3],
        ['label' => 'En attente', 'value' => 'attente', 'count' => 1],
        ['label' => 'Confirmé', 'value' => 'confirme', 'count' => 2],
    ];
    $rows = [
        ['22/12/2026 · 10:30', 'IRM', 'Confirmé', 'confirme', true],
        ['05/01/2027 · 09:45', 'Scanner', 'En attente', 'attente', true],
        ['19/12/2026 · 14:00', 'Échographie', 'Confirmé', 'confirme', false],
    ];
@endphp

@section('content')
    <div class="grid grid--4">
        <x-stat-card icon="calendar-plus" value="2" label="Rendez-vous à venir" />
        <x-stat-card icon="list" value="1" label="En attente" />
        <x-stat-card icon="document" value="3" label="Comptes rendus" />
        <x-stat-card icon="alert" value="2" label="Alertes" tone="danger" />
    </div>

    <div class="stack">
        <x-alert type="danger" title="Alerte contre-indication">Exemple : pacemaker déclaré, prévenir le radiologue.</x-alert>
        <x-alert type="warning" title="Avertissement">2 rendez-vous tombent dans cette période.</x-alert>
        <x-alert type="info">Annulation possible jusqu’à 24 h avant l’examen.</x-alert>
    </div>

    <section class="card stack" aria-labelledby="demo-title">
        <h2 id="demo-title">Filtre JavaScript, tableau et interrupteurs</h2>

        <x-filter-chips mode="button" target="#demo-rows" :items="$chips" label="Filtrer par statut" />

        {{-- Un interrupteur "submit" = formulaire POST avec @csrf (jamais de modification par GET) --}}
        <x-data-table caption="Rendez-vous (exemple)" :columns="['Date et heure', 'Examen', 'Statut', 'Ouvert']" body-id="demo-rows">
            @foreach ($rows as [$date, $exam, $status, $key, $on])
                <tr data-status="{{ $key }}">
                    <th scope="row">{{ $date }}</th>
                    <td>{{ $exam }}</td>
                    <td><x-badge :status="$status" /></td>
                    <td>
                        <form method="POST" action="#">
                            @csrf
                            <x-toggle mode="submit" name="active" :checked="$on" on-label="Actif" off-label="Désactivé" :label="'Rendez-vous '.$exam" />
                        </form>
                    </td>
                </tr>
            @endforeach
        </x-data-table>

        <p>
            <x-badge status="Prêt" /> <x-badge status="À préparer" /> <x-badge status="Annulé" /> <x-badge status="Terminé" />
            <x-badge status="Désactivé" /> <x-badge status="En cours" /> <x-badge status="Résolu" /> <x-badge status="Succès" /> <x-badge status="Échec" />
            <x-badge tone="danger">Pacemaker</x-badge>
        </p>

        <x-toggle name="monday" label="Lundi" :checked="true" on-label="Ouvert" off-label="Fermé" />
    </section>
@endsection
