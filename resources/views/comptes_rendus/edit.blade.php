@extends('layouts.dashboard', ['role' => 'doctor', 'unreadCount' => 0])
@section('title', 'Compte rendu')
@section('subtitle', 'Saisissez les résultats de l’examen.')

@section('content')
    @php($valide = $rapport?->status === 'validated')

    <div class="btn-row">
        <a class="btn btn--sm btn--outline" href="{{ route('comptes-rendus.index') }}">← Retour à la liste</a>
        <a class="btn btn--sm btn--outline" href="{{ route('ordonnances.create', $examen->id) }}">Rédiger une ordonnance</a>
        @if ($valide)
            <a class="btn btn--sm btn--primary" href="{{ route('pdf.compte-rendu', $examen->id) }}">Télécharger le PDF</a>
        @endif
    </div>

    @if ($errors->any())
        <x-alert type="danger" title="À corriger">
            @foreach ($errors->all() as $erreur) <span>{{ $erreur }}</span><br> @endforeach
        </x-alert>
    @endif

    <style>
        .f4-cols { display: grid; grid-template-columns: minmax(0, 1fr) 19rem; gap: 1.25rem; align-items: start; }
        .f4-cols > * { align-content: start; }
        .f4-constantes { display: grid; grid-template-columns: 1fr 1fr; gap: .6rem; }
        .f4-constantes div { padding: .6rem .8rem; border-radius: 12px; background: #f2f7fc; }
        .f4-constantes strong { display: block; }
        @media (max-width: 1200px) { .f4-cols { grid-template-columns: 1fr; } }
    </style>

    <div class="f4-cols">
    <div class="stack">
    <section class="card stack">
        <h2>{{ $examen->last_name }} {{ $examen->first_name }}</h2>
        <p>{{ $examen->examen }} · {{ \Carbon\Carbon::parse($examen->starts_at)->format('d/m/Y H:i') }}@if ($salle) · {{ $salle }}@endif</p>
        @if ($rapport)
            <p>
                <x-badge :tone="$valide ? 'success' : 'warning'">{{ $valide ? 'Validé' : 'Brouillon' }} · version {{ $rapport->version }} · enregistré le {{ \Carbon\Carbon::parse($rapport->updated_at)->format('d/m à H:i') }}</x-badge>
            </p>
        @endif

        @php($modeles = str_contains(mb_strtoupper($examen->examen), 'IRM') ? ['IRM cérébrale' => 'cérébrale', 'IRM genou' => 'du genou', 'IRM rachis' => 'du rachis'] : [])
        @if (! $valide && $modeles)
            <div class="btn-row" role="group" aria-label="Insérer un modèle">
                <span>Insérer un modèle :</span>
                @foreach ($modeles as $nom => $zone)
                    <button class="btn btn--sm btn--outline" type="button" data-modele="{{ $zone }}">{{ $nom }}</button>
                @endforeach
            </div>
        @endif
    </section>

    <section class="card stack">
        <form method="POST" action="{{ route('comptes-rendus.save', $examen->id) }}">
            @csrf
            @foreach ([
                'indication' => ['Indication', 'Raison de l’examen'],
                'technique' => ['Technique', 'Séquences réalisées, produit de contraste…'],
                'findings' => ['Résultats', 'Description des constatations'],
                'conclusion' => ['Conclusion', 'Synthèse et recommandations'],
            ] as $champ => [$libelle, $aide])
                <div class="field">
                    <label for="{{ $champ }}">{{ $libelle }}</label>
                    <textarea id="{{ $champ }}" name="{{ $champ }}" maxlength="5000" placeholder="{{ $aide }}" @readonly($valide)>{{ old($champ, $rapport?->$champ) }}</textarea>
                </div>
            @endforeach

            @unless ($valide)
                <div class="btn-row">
                    <button class="btn btn--outline" type="submit" name="action" value="brouillon">Enregistrer le brouillon</button>
                    <button class="btn btn--primary" type="submit" name="action" value="valider">Valider et signer</button>
                </div>
            @endunless
        </form>

        <x-alert type="info">Un compte rendu validé n’est plus modifiable : toute correction crée une nouvelle version.</x-alert>

        @if ($valide)
            <form method="POST" action="{{ route('comptes-rendus.corriger', $examen->id) }}">
                @csrf
                <button class="btn btn--outline" type="submit">Créer une version corrigée</button>
            </form>
        @endif
    </section>

    <section class="card stack">
        <h2>Fichiers de résultat</h2>
        @forelse ($resultats as $doc)
            <p><a href="{{ route('resultats.download', $doc->id) }}">{{ $doc->original_name }}</a></p>
        @empty
            <p>Aucun fichier.</p>
        @endforelse

        @if ($rapport?->status === 'draft')
            <form method="POST" action="{{ route('resultats.store', $examen->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label for="fichier">Fichier (PDF, JPG ou PNG, 10 Mo maximum)</label>
                    <input id="fichier" type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" required>
                    <p class="form-hint">Enregistrez votre brouillon avant d’ajouter un fichier.</p>
                </div>
                <button class="btn btn--outline" type="submit">Ajouter</button>
            </form>
        @elseif (! $rapport)
            <p class="form-hint">Enregistrez d’abord un brouillon pour ajouter un fichier.</p>
        @endif
    </section>
    </div>

    <aside class="stack">
        @if ($contreIndications || $allergies)
            <x-alert type="danger" title="Contre-indication ou allergie déclarée">
                {{ $contreIndications }}@if ($allergies) <br>Allergies : {{ $allergies }} @endif
            </x-alert>
        @endif

        <section class="card stack">
            <h3>Constantes du jour</h3>
            @if ($constantes)
                <div class="f4-constantes">
                    <div><strong>{{ $constantes->systolic_pressure && $constantes->diastolic_pressure ? $constantes->systolic_pressure.'/'.$constantes->diastolic_pressure : '—' }}</strong>Tension (mmHg)</div>
                    <div><strong>{{ $constantes->heart_rate ?? '—' }}</strong>bpm</div>
                    <div><strong>{{ $constantes->temperature ?? '—' }}</strong>°C</div>
                    <div><strong>{{ $constantes->weight_kg ?? '—' }}</strong>kg</div>
                </div>
            @else
                <p>Aucune constante saisie.</p>
            @endif
        </section>

        <section class="card stack">
            <h3>Prescription jointe</h3>
            @forelse ($piecesJointes as $doc)
                <p><a href="{{ route('pieces-jointes.download', $doc->id) }}">{{ $doc->original_name }}</a><br><small>Ajouté par le patient</small></p>
            @empty
                <p>Aucun fichier joint.</p>
            @endforelse
        </section>

        <section class="card stack">
            <h3>Examens précédents</h3>
            @forelse ($precedents as $ancien)
                <p>{{ $ancien->examen }}<br><small>{{ \Carbon\Carbon::parse($ancien->starts_at)->format('d/m/Y') }}</small><br>
                    <a class="btn btn--sm btn--outline" href="{{ route('comptes-rendus.edit', $ancien->id) }}">Voir</a></p>
            @empty
                <p>Aucun examen précédent.</p>
            @endforelse
        </section>
    </aside>
    </div>

    <script>
        // Un modèle ne remplit que les champs vides et ne rédige aucun résultat à la place du médecin
        document.querySelectorAll('[data-modele]').forEach(function (bouton) {
            bouton.addEventListener('click', function () {
                const zone = bouton.dataset.modele;
                const textes = {
                    technique: 'IRM ' + zone + ' : séquences [à compléter]. Produit de contraste : [à compléter].',
                    findings: 'Analyse ' + zone + ' : [à compléter]',
                    conclusion: '[à compléter]'
                };
                Object.keys(textes).forEach(function (champ) {
                    const element = document.getElementById(champ);
                    if (! element.value.trim()) element.value = textes[champ];
                });
            });
        });
    </script>
@endsection
