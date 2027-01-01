@extends('layouts.dashboard', ['role' => 'doctor', 'unreadCount' => 0])
@section('title', 'Agenda du jour')
@section('subtitle', 'Vos examens et les demandes à traiter aujourd’hui.')

@section('content')
    <div class="grid grid--4">
        <x-stat-card icon="calendar-plus" :value="$agenda->count()" label="Examens aujourd’hui" />
        <x-stat-card icon="list" :value="$nombreDemandes" label="Demandes en attente" />
        <x-stat-card icon="document" :value="$nombreARediger" label="Comptes rendus à rédiger" />
        <x-stat-card icon="calendar-plus" :value="$prochain ? \Carbon\Carbon::parse($prochain->starts_at)->format('H:i') : '—'" label="Prochain patient" />
    </div>

    <div class="grid grid--2" style="align-items: start">
        <section class="card stack">
            <h2>Agenda</h2>
            @forelse ($agenda as $rdv)
                <div>
                    <p><strong>{{ \Carbon\Carbon::parse($rdv->starts_at)->format('H:i') }} · {{ $rdv->last_name }} {{ $rdv->first_name }}</strong><br>
                        {{ $rdv->examen }} · {{ $rdv->salle }}</p>
                    @if ($rdv->alerte) <p><x-badge tone="danger">{{ $rdv->alerte }}</x-badge></p> @endif
                    @if ($rdv->statut_rapport === 'validated')
                        <x-badge tone="success">Compte rendu validé</x-badge>
                    @else
                        <a class="btn btn--sm btn--primary" href="{{ route('comptes-rendus.edit', $rdv->id) }}">Rédiger le compte rendu</a>
                    @endif
                </div>
            @empty
                <p>Aucun examen aujourd’hui.</p>
            @endforelse
        </section>

        <div class="stack" style="align-content: start">
            <section class="card stack">
                <h2>Comptes rendus à rédiger</h2>
                @forelse ($aRediger as $rdv)
                    <p>{{ $rdv->last_name }} {{ $rdv->first_name }} · {{ $rdv->examen }}<br>
                        <small>{{ \Carbon\Carbon::parse($rdv->starts_at)->format('d/m/Y H:i') }}{{ $rdv->statut_rapport === 'draft' ? ' · brouillon' : '' }}</small><br>
                        <a class="btn btn--sm btn--outline" href="{{ route('comptes-rendus.edit', $rdv->id) }}">Ouvrir</a></p>
                @empty
                    <p>Tout est à jour.</p>
                @endforelse
                <p><a href="{{ route('comptes-rendus.index') }}">Voir tous les comptes rendus</a></p>
            </section>

            <section class="card stack">
                <h2>Demandes à traiter</h2>
                @forelse ($demandes as $rdv)
                    <p><strong>{{ $rdv->last_name }} {{ $rdv->first_name }}</strong> · {{ $rdv->examen }}<br>
                        <small>{{ \Carbon\Carbon::parse($rdv->starts_at)->format('d/m · H:i') }}</small></p>
                @empty
                    <p>Aucune demande en attente.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
