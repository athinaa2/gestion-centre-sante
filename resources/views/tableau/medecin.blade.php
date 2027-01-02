@extends('layouts.dashboard', ['role' => 'doctor', 'unreadCount' => 0])
@section('title', 'Agenda du jour')
@section('subtitle', 'Vos examens et les demandes à traiter aujourd’hui.')

@section('content')
    <style>
        .ag-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; }
        .ag-cols { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 1.25rem; align-items: start; }
        .ag-cols > * { align-content: start; }
        .ag-ligne { display: grid; grid-template-columns: 3.5rem minmax(0, 1fr); gap: .8rem; align-items: stretch; }
        .ag-heure { padding-top: .9rem; font-weight: 700; color: #1e3a5f; }
        .ag-rdv { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .8rem; padding: .85rem 1.1rem; border-radius: 14px; border-left: 4px solid #2d6cbe; background: #f2f7fc; }
        .ag-rdv p { margin: 0; }
        .ag-rdv--alerte { border-left-color: #b3261e; }
        .ag-rdv--fait { border-left-color: #9aa8b6; }
        .ag-rdv--prochain { background: #e6f1f8; }
        .ag-item { display: flex; align-items: center; justify-content: space-between; gap: .8rem; padding: .7rem 0; border-bottom: 1px solid #e6f1f8; }
        .ag-item p { margin: 0; }
        @media (max-width: 1100px) { .ag-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } .ag-cols { grid-template-columns: minmax(0, 1fr); } }
        @media (max-width: 480px) { .ag-stats { grid-template-columns: minmax(0, 1fr); } .ag-rdv .btn { width: 100%; white-space: normal; } }
    </style>

    <div class="ag-stats">
        <x-stat-card icon="calendar-plus" :value="$agenda->count()" label="Examens aujourd’hui" />
        <x-stat-card icon="inbox" :value="$nombreDemandes" label="Demandes en attente" />
        <x-stat-card icon="pencil" :value="$nombreARediger" label="Comptes rendus à rédiger" />
        <x-stat-card icon="clock" :value="$prochain ? \Carbon\Carbon::parse($prochain->starts_at)->format('H:i') : '—'" label="Prochain patient" />
    </div>

    <div class="ag-cols">
        <section class="card stack" aria-labelledby="titre-agenda">
            <h3 id="titre-agenda">Agenda</h3>
            @forelse ($agenda as $rdv)
                @php
                    $valide = $rdv->statut_rapport === 'validated';
                    $estProchain = $prochain && $prochain->id === $rdv->id;
                    $passe = \Carbon\Carbon::parse($rdv->starts_at)->isPast();
                @endphp
                <div class="ag-ligne">
                    <span class="ag-heure">{{ \Carbon\Carbon::parse($rdv->starts_at)->format('H:i') }}</span>
                    <div @class(['ag-rdv', 'ag-rdv--fait' => $valide, 'ag-rdv--alerte' => $rdv->alerte && ! $valide, 'ag-rdv--prochain' => $estProchain])>
                        <div>
                            <p><strong>{{ $rdv->last_name }} {{ $rdv->first_name }}</strong>
                                @if ($rdv->alerte) <x-badge tone="danger">{{ $rdv->alerte }}</x-badge> @endif</p>
                            <p><small>{{ $rdv->examen }} · {{ $rdv->salle }}@if ($estProchain) · Prochain patient @endif</small></p>
                        </div>
                        @if ($valide)
                            <x-badge tone="success">Compte rendu validé</x-badge>
                        @elseif ($passe || $rdv->status === 'completed')
                            <a class="btn btn--sm btn--primary" href="{{ route('comptes-rendus.edit', $rdv->id) }}">{{ $rdv->statut_rapport ? 'Continuer le brouillon' : 'Rédiger le compte rendu' }}</a>
                        @elseif ($estProchain)
                            <a class="btn btn--sm btn--outline" href="{{ route('comptes-rendus.edit', $rdv->id) }}">Ouvrir le dossier</a>
                        @else
                            <x-badge tone="info">À venir</x-badge>
                        @endif
                    </div>
                </div>
            @empty
                <p>Aucun examen aujourd’hui.</p>
            @endforelse
        </section>

        <div class="stack">
            <section class="card">
                <h3>Demandes à traiter</h3>
                @forelse ($demandes as $rdv)
                    <div class="ag-item">
                        <p><strong>{{ $rdv->last_name }} {{ $rdv->first_name }}</strong> · {{ $rdv->examen }}<br>
                            <small>{{ \Carbon\Carbon::parse($rdv->starts_at)->format('d/m · H:i') }}</small></p>
                    </div>
                @empty
                    <p>Aucune demande en attente.</p>
                @endforelse
            </section>

        </div>
    </div>
@endsection
