@extends('layouts.dashboard', ['role' => 'doctor'])
@section('title', 'Ordonnances')
@section('subtitle', 'Rédigez une ordonnance et générez le PDF.')

@section('content')
    <style>
        .or { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 1.25rem; align-items: stretch; }
        .or-duo { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); gap: 1rem; }
        .or-feuille { background: #fff; border: 1px solid #e1ecf5; border-radius: 10px; padding: 2rem; color: #1e3a5f; display: flex; flex-direction: column; }
        .or-tete { display: flex; justify-content: space-between; gap: 1rem; padding-bottom: 1.1rem; border-bottom: 1px solid #e1ecf5; }
        .or-tete p { margin: 0; }
        .or-tete strong { font-size: 1.15rem; }
        .or-feuille h2 { font-family: var(--font-body) !important; font-size: 1.1rem; margin: 1.25rem 0 .75rem; }
        .or-signature { text-align: right; margin-top: 5rem; }
        .or-anciennes { margin-top: 1.25rem; border-top: 1px solid #e6f1f8; }
        .or-anciennes > div { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; padding: .7rem 0; border-bottom: 1px solid #e6f1f8; }
        .or-anciennes span { flex: 1; min-width: 9rem; }
        @media (max-width: 1100px) { .or { grid-template-columns: minmax(0, 1fr); } }
    </style>

    @if ($errors->any())
        <x-alert type="danger" title="À corriger">
            @foreach ($errors->all() as $erreur) <span>{{ $erreur }}</span><br> @endforeach
        </x-alert>
    @endif

    <div class="or">
        <section class="card mc-carte">
            <form method="POST" action="{{ route('ordonnances.store', $examen->id) }}">
                @csrf
                <div class="or-duo">
                    <div class="mc-champ">
                        <label for="patient">Patient</label>
                        <select id="patient" onchange="window.location = this.value">
                            @foreach ($patients as $p)
                                <option value="{{ route('ordonnances.create', $p->id) }}" @selected($p->id === $examen->id)>{{ $p->last_name }} {{ $p->first_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mc-champ">
                        <label for="type">Type</label>
                        <select id="type" name="type">
                            @foreach (['Ordonnance d’imagerie', 'Traitement', 'Préparation à un examen', 'Examen complémentaire'] as $type)
                                <option @selected(old('type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mc-champ">
                    <label for="lignes">Lignes de prescription</label>
                    <textarea id="lignes" name="lignes" rows="3" required>{{ old('lignes') }}</textarea>
                    <div id="liste-lignes" hidden></div>
                </div>
                <p><button class="mc-btn" type="button" id="ajouter-ligne" hidden>+ Ajouter une ligne</button></p>
                <div class="mc-champ">
                    <label for="comment">Commentaire pour le patient</label>
                    <textarea id="comment" name="comment" rows="4" placeholder="Conseils, précautions…">{{ old('comment') }}</textarea>
                </div>
                <div class="mc-actions">
                    <button class="mc-btn" type="button" id="voir-apercu">Aperçu</button>
                    <button class="mc-btn mc-btn--plein" type="submit">Générer le PDF</button>
                </div>
            </form>

            @if ($ordonnances->isNotEmpty())
                <div class="or-anciennes">
                    @foreach ($ordonnances as $o)
                        <div>
                            <span>{{ $o->type }}<br><small>{{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y H:i') }}</small></span>
                            <a class="mc-btn mc-btn--discret" href="{{ route('pdf.ordonnance', ['prescription' => $o->id, 'apercu' => 1]) }}" target="_blank" rel="noopener">Voir le PDF</a>
                            <a class="mc-btn mc-btn--discret" href="{{ route('pdf.ordonnance', $o->id) }}">Télécharger</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <article class="or-feuille" id="apercu" aria-label="Aperçu de l’ordonnance" hidden>
            <div class="or-tete">
                <div><p><strong>Centre de Radiologie</strong></p><p>Tanger</p></div>
                <p>Le {{ now()->format('d/m/Y') }}</p>
            </div>
            <h2>ORDONNANCE</h2>
            <p id="apercu-type" hidden></p>
            <p>Patient : {{ $examen->last_name }} {{ $examen->first_name }}</p>
            <ul id="apercu-lignes"></ul>
            <p id="apercu-commentaire" style="white-space: pre-line"></p>
            <p class="or-signature">Dr. {{ auth()->user()->last_name }} {{ auth()->user()->first_name }}<br>Signature</p>
        </article>
    </div>

    <script>
        (function () {
            const zone = document.getElementById('lignes');
            const liste = document.getElementById('liste-lignes');
            const ajouter = document.getElementById('ajouter-ligne');
            const type = document.getElementById('type');
            const commentaire = document.getElementById('comment');

            function apercu() {
                zone.value = Array.from(liste.querySelectorAll('input')).map(i => i.value.trim()).filter(Boolean).join('\n');
                document.getElementById('apercu-type').textContent = type.value;
                document.getElementById('apercu-commentaire').textContent = commentaire.value;
                const ul = document.getElementById('apercu-lignes');
                ul.replaceChildren(...zone.value.split('\n').filter(Boolean).map(function (texte) {
                    const li = document.createElement('li');
                    li.textContent = texte;
                    return li;
                }));
            }

            function ligne(valeur) {
                const champ = document.createElement('div');
                champ.className = 'mc-champ';
                const input = document.createElement('input');
                input.type = 'text';
                input.maxLength = 255;
                input.value = valeur;
                input.placeholder = 'Prescription ou recommandation';
                input.setAttribute('aria-label', 'Ligne de prescription ' + (liste.children.length + 1));
                input.addEventListener('input', apercu);
                champ.appendChild(input);
                liste.appendChild(champ);
                return input;
            }

            const initiales = zone.value.split(/\r?\n/).filter(Boolean);
            // au moins deux champs, comme sur la maquette
            initiales.concat(['', '']).slice(0, Math.max(initiales.length, 2)).forEach(ligne);
            zone.hidden = true;
            zone.required = false;
            liste.hidden = ajouter.hidden = document.getElementById('apercu').hidden = false;
            ajouter.addEventListener('click', function () {
                if (liste.children.length < 20) ligne('').focus();
            });
            document.getElementById('voir-apercu').addEventListener('click', function () {
                apercu();
                document.getElementById('apercu').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
            type.addEventListener('change', apercu);
            commentaire.addEventListener('input', apercu);
            apercu();
        })();
    </script>
@endsection
