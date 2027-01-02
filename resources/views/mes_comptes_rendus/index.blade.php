@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => $nonLues])
@section('title', 'Mon dossier médical')
@section('subtitle', 'Vos informations de santé : lecture seule, visibles uniquement par vous.')

@section('content')
    <style>
        .md-info { padding: .9rem 1rem; border-radius: 14px; background: #e6f1f8; font-size: .9rem; margin: 0; }
        .md-grille { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
        .md-grille > .card { align-content: start; margin: 0; }
        .md-grille h3, .md-graphe h3 { margin: 0 0 .8rem; }
        .md-champ { margin: 0 0 .25rem; color: #1e3a5f; }
        .md-ligne { display: flex; align-items: center; gap: .85rem; padding: .75rem 0; border-bottom: 1px solid #e6f1f8; }
        .md-ligne > svg { width: 1.15rem; height: 1.15rem; flex: none; color: #1e3a5f; }
        .md-ligne div { flex: 1; min-width: 0; line-height: 1.35; }
        .md-ligne a.md-titre { color: inherit; text-decoration: none; }
        .md-ligne small { display: block; font-size: .85rem; }
        .md-pdf { display: inline-flex; align-items: center; gap: .5rem; padding: .65rem 1.4rem; border: 1.5px solid #1f4e8c; border-radius: 999px; color: #4a6078; font-weight: 700; font-size: .8rem; text-decoration: none; }
        .md-graphe svg { display: block; width: 100%; max-width: 600px; margin: 0 auto; }
        .md-graphe text { fill: #6b7f95; font-size: 11px; }
        .md-note { font-size: .8rem; margin: .5rem 0 0; }
        @media (max-width: 800px) { .md-grille { grid-template-columns: minmax(0, 1fr); } }
    </style>

    <p class="md-info">Ces informations sont celles que vous déclarez lors de vos demandes de rendez-vous. Vous pouvez les mettre à jour à chaque nouvelle demande.</p>

    <div class="md-grille">
        <section class="card">
            <h3>Antécédents et allergies</h3>
            <p class="md-champ"><strong>Antécédents :</strong> {{ $infos['medical_history'] ?? '[à renseigner]' }}</p>
            <p class="md-champ"><strong>Allergies :</strong> {{ $infos['allergies'] ?? '[à renseigner]' }}</p>
        </section>

        <section class="card">
            <h3>Traitements et contre-indications</h3>
            <p class="md-champ"><strong>Traitements en cours :</strong> {{ $infos['current_treatments'] ?? '[à renseigner]' }}</p>
            <p class="md-champ"><strong>Contre-indications :</strong> {{ $infos['contraindications'] ?? '[à renseigner]' }}</p>
        </section>

        <section class="card">
            <h3>Comptes rendus</h3>
            @forelse ($rapports as $rapport)
                @php $m = $medecins->get($rapport->doctor_id); @endphp
                <div class="md-ligne">
                    <x-icon name="document" />
                    <div>
                        <a class="md-titre" href="{{ route('mes-comptes-rendus.show', $rapport->appointment_id) }}">{{ $rapport->examen }}</a>
                        <small>{{ \Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y') }} · Dr. {{ $m?->last_name }} {{ $m?->first_name }}</small>
                    </div>
                    <a class="md-pdf" href="{{ route('pdf.compte-rendu', $rapport->appointment_id) }}" aria-label="Télécharger le compte rendu en PDF">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg> PDF
                    </a>
                </div>
            @empty
                <p>Aucun compte rendu disponible pour le moment.</p>
            @endforelse
        </section>

        <section class="card">
            <h3>Ordonnances</h3>
            @forelse ($ordonnances as $o)
                @php $m = $medecins->get($o->doctor_id); @endphp
                <div class="md-ligne">
                    <x-icon name="document" />
                    <div>
                        {{ $o->type }}
                        <small>{{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y') }} · Dr. {{ $m?->last_name }} {{ $m?->first_name }}</small>
                    </div>
                    <a class="md-pdf" href="{{ route('pdf.ordonnance', $o->id) }}" aria-label="Télécharger l’ordonnance en PDF">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg> PDF
                    </a>
                </div>
            @empty
                <p>Aucune ordonnance pour le moment.</p>
            @endforelse
        </section>
    </div>

    @php
        // Sans aucune mesure, on montre la courbe d'exemple de la maquette, annoncée comme exemple
        $exemple = $poids->isEmpty();
        $mois = [1 => 'Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];
        $valeurs = $exemple ? [68, 69.5, 69, 72, 73] : $poids->pluck('weight_kg')->map(fn ($v) => (float) $v)->all();
        $libelles = $exemple ? ['Juin', 'Sept.', 'Oct.', 'Nov.', 'Déc.']
            : $poids->map(fn ($p) => $mois[\Carbon\Carbon::parse($p->measured_at)->month])->all();
        $bas = min($valeurs);
        $ecart = max(max($valeurs) - $bas, 1);
        $n = count($valeurs);
        $points = [];
        foreach ($valeurs as $i => $v) {
            $points[] = [
                $n > 1 ? round(22 + $i * 556 / ($n - 1), 1) : 300,
                round(110 - ($v - $bas) / $ecart * 65, 1),
                $v,
            ];
        }
    @endphp
    <section class="card md-graphe">
        <h3>Mes constantes : poids (kg)</h3>
        <svg viewBox="0 0 600 190" role="img" aria-label="Évolution du poids : {{ implode(', ', $valeurs) }} kg">
            @foreach ([15, 68, 121, 164] as $y)
                <line x1="0" x2="600" y1="{{ $y }}" y2="{{ $y }}" stroke="#e1ecf5" />
            @endforeach
            <polyline fill="none" stroke="#2d6cbe" stroke-width="3" points="{{ collect($points)->map(fn ($p) => $p[0].','.$p[1])->implode(' ') }}" />
            @foreach ($points as $i => $p)
                <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="5" fill="#fff" stroke="#2d6cbe" stroke-width="3"><title>{{ $p[2] }} kg</title></circle>
                <text x="{{ $p[0] }}" y="184" text-anchor="middle">{{ $libelles[$i] }}</text>
            @endforeach
        </svg>
        <p class="md-note">@if ($exemple) Exemple de données. @endif Les constantes sont saisies par le technicien lors de vos examens.</p>
    </section>
@endsection
