@extends('layouts.dashboard', ['role' => 'doctor'])
@section('title', 'Compte rendu')
@section('subtitle', 'Saisissez les résultats de l’examen.')

@section('content')
    @php
        $valide = $rapport?->status === 'validated';
        $pdfPret = \Illuminate\Support\Facades\DB::table('reports')->where('appointment_id', $examen->id)->where('status', 'validated')->exists();
        $modeles = str_contains(mb_strtoupper($examen->examen), 'IRM') ? ['IRM cérébrale' => 'cérébrale', 'IRM genou' => 'du genou', 'IRM rachis' => 'du rachis'] : [];
        $tension = null;
        if ($constantes?->systolic_pressure && $constantes?->diastolic_pressure) {
            // 120/80 mmHg s'affiche « 12/8 », comme sur la maquette
            $cm = fn ($v) => str_replace('.', ',', (string) ($v >= 30 ? round($v / 10, 1) : $v));
            $tension = $cm($constantes->systolic_pressure).'/'.$cm($constantes->diastolic_pressure);
        }
        $nombre = fn ($v) => $v === null ? '—' : str_replace('.', ',', (string) (float) $v);
    @endphp
    <style>
        .cr { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); gap: 1.25rem; align-items: start; }
        .cr-droite { display: grid; gap: 1.25rem; }
        .cr-tete { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; margin-bottom: 1.1rem; }
        .cr-tete h2 { margin: 0; font-family: var(--font-body) !important; font-size: 1.2rem; font-weight: 700 !important; }
        .cr-tete p { margin: 0; font-size: .9rem; opacity: .85; }
        .cr-alerte { display: flex; gap: .85rem; padding: 1.1rem 1.25rem; border: 1px solid #f0c4c4; border-radius: 18px; background: #fbe9e9; color: #7d1f1f; font-size: .9rem; }
        .cr-alerte p { margin: 0; }
        .cr-alerte svg { width: 1.3rem; height: 1.3rem; flex: none; }
        .cr-constantes { display: grid; grid-template-columns: 1fr 1fr; gap: .65rem; }
        .cr-constantes div { padding: .7rem .8rem; border-radius: 12px; background: #f2f7fc; font-size: .8rem; }
        .cr-constantes strong { display: block; font-size: 1.05rem; color: #1e3a5f; }
        .cr-ligne { display: flex; align-items: center; gap: .75rem; padding: .7rem 0; border-bottom: 1px solid #e6f1f8; }
        .cr-ligne:last-child { border-bottom: 0; }
        .cr-ligne > svg { width: 1.15rem; height: 1.15rem; flex: none; }
        .cr-ligne > div { flex: 1; min-width: 0; line-height: 1.35; overflow-wrap: anywhere; }
        .cr-ligne small { display: block; font-size: .82rem; opacity: .85; }
        .cr-pdf { margin-top: .9rem; padding-top: .9rem; border-top: 1px solid #e6f1f8; }
        .cr-joindre summary { cursor: pointer; font-weight: 700; color: #1f4e8c; }
        @media (max-width: 1150px) { .cr { grid-template-columns: minmax(0, 1fr); } }
    </style>

    @if ($errors->any())
        <x-alert type="danger" title="À corriger">
            @foreach ($errors->all() as $erreur) <span>{{ $erreur }}</span><br> @endforeach
        </x-alert>
    @endif

    <div class="cr">
        <section class="card mc-carte">
            <div class="cr-tete">
                <div>
                    <h2>{{ $examen->last_name }} {{ $examen->first_name }}</h2>
                    <p>{{ $examen->examen }} · {{ \Carbon\Carbon::parse($examen->starts_at)->format('H:i') }}@if ($salle) · {{ $salle }}@endif</p>
                </div>
                @if ($rapport)
                    <x-badge :tone="$valide ? 'success' : 'warning'">{{ $valide ? 'Validé' : 'Brouillon' }} · enregistré à {{ \Carbon\Carbon::parse($rapport->updated_at)->format('H:i') }}</x-badge>
                @endif
            </div>

            @if (! $valide && $modeles)
                <div class="mc-actions" role="group" aria-label="Insérer un modèle" style="margin-bottom: 1.25rem">
                    <span class="mc-btn mc-btn--discret">Insérer un modèle :</span>
                    @foreach ($modeles as $nom => $zone)
                        <button class="mc-btn mc-btn--discret" type="button" data-modele="{{ $zone }}">{{ $nom }}</button>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('comptes-rendus.save', $examen->id) }}">
                @csrf
                @foreach ([
                    'indication' => ['Indication', 'Raison de l’examen', 2],
                    'technique' => ['Technique', 'Séquences réalisées, produit de contraste…', 3],
                    'findings' => ['Résultats', 'Description des constatations', 7],
                    'conclusion' => ['Conclusion', 'Synthèse et recommandations', 4],
                ] as $champ => [$libelle, $aide, $lignes])
                    <div class="mc-champ">
                        <label for="{{ $champ }}">{{ $libelle }}</label>
                        <textarea id="{{ $champ }}" name="{{ $champ }}" rows="{{ $lignes }}" maxlength="5000" placeholder="{{ $aide }}" @readonly($valide)>{{ old($champ, $rapport?->$champ) }}</textarea>
                    </div>
                @endforeach

                <p class="mc-note">Un compte rendu validé n’est plus modifiable : toute correction crée une nouvelle version.</p>

                @unless ($valide)
                    <div class="mc-actions">
                        <button class="mc-btn" type="submit" name="action" value="brouillon">Enregistrer le brouillon</button>
                        <button class="mc-btn mc-btn--plein" type="submit" name="action" value="valider">Valider et signer</button>
                    </div>
                @endunless
            </form>

            @if ($valide)
                <form method="POST" action="{{ route('comptes-rendus.corriger', $examen->id) }}">
                    @csrf
                    <button class="mc-btn" type="submit">Créer une version corrigée</button>
                </form>
            @endif

            <div class="mc-actions cr-pdf">
                @if ($pdfPret)
                    <a class="mc-btn mc-btn--plein" href="{{ route('pdf.compte-rendu', ['appointment' => $examen->id, 'apercu' => 1]) }}" target="_blank" rel="noopener">Générer le PDF</a>
                    <a class="mc-btn" href="{{ route('pdf.compte-rendu', $examen->id) }}">Télécharger</a>
                @else
                    <span class="mc-btn" aria-disabled="true">Générer le PDF</span>
                    <span class="mc-btn" aria-disabled="true">Télécharger</span>
                    <small>Disponible après « Valider et signer ».</small>
                @endif
            </div>
        </section>

        <aside class="cr-droite">
            @if ($contreIndications || $allergies)
                <div class="cr-alerte" role="alert">
                    <x-icon name="alert" />
                    <div>
                        <p><strong>Contre-indication déclarée</strong></p>
                        <p>{{ $contreIndications ?? '[à renseigner]' }}. Allergie : {{ $allergies ?? '[à renseigner]' }}.</p>
                    </div>
                </div>
            @endif

            <section class="card mc-carte">
                <h3>Constantes du jour</h3>
                <div class="cr-constantes">
                    <div><strong>{{ $tension ?? '—' }}</strong>Tension</div>
                    <div><strong>{{ $constantes->heart_rate ?? '—' }}</strong>bpm</div>
                    <div><strong>{{ $nombre($constantes->temperature ?? null) }} °C</strong>Température</div>
                    <div><strong>{{ $nombre($constantes->weight_kg ?? null) }} kg</strong>Poids</div>
                </div>
            </section>

            <section class="card mc-carte">
                <h3>Prescription jointe</h3>
                @forelse ($piecesJointes as $doc)
                    <div class="cr-ligne">
                        <x-icon name="document" />
                        <div>{{ $doc->original_name }}<small>{{ strtoupper(pathinfo($doc->original_name, PATHINFO_EXTENSION)) }} · ajouté par le patient</small></div>
                        <a class="mc-btn mc-btn--discret" href="{{ route('pieces-jointes.download', $doc->id) }}">Ouvrir</a>
                    </div>
                @empty
                    <p>Aucun fichier joint.</p>
                @endforelse
            </section>

            <section class="card mc-carte">
                <h3>Examens précédents</h3>
                @forelse ($precedents as $ancien)
                    <div class="cr-ligne">
                        <div>{{ $ancien->examen }}<small>{{ \Carbon\Carbon::parse($ancien->starts_at)->format('d/m/Y') }}</small></div>
                        <a class="mc-btn mc-btn--discret" href="{{ route('comptes-rendus.edit', $ancien->id) }}">Voir</a>
                    </div>
                @empty
                    <p>Aucun examen précédent.</p>
                @endforelse
            </section>

            {{-- F4.5 : fichier de résultat, replié pour garder la page comme la maquette --}}
            <details class="card mc-carte cr-joindre" @if ($errors->has('fichier')) open @endif>
                <summary>Joindre un document ({{ $resultats->count() }})</summary>
                @foreach ($resultats as $doc)
                    <p><a href="{{ route('resultats.download', $doc->id) }}">{{ $doc->original_name }}</a></p>
                @endforeach
                @if ($rapport?->status === 'draft')
                    <form method="POST" action="{{ route('resultats.store', $examen->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mc-champ">
                            <label for="fichier">Fichier (PDF, JPG ou PNG, 10 Mo maximum)</label>
                            <input id="fichier" type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <button class="mc-btn mc-btn--discret" type="submit">Ajouter</button>
                    </form>
                @elseif (! $rapport)
                    <p><small>Enregistrez d’abord un brouillon pour ajouter un fichier.</small></p>
                @endif
            </details>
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
