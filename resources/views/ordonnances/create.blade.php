@extends('layouts.dashboard', ['role' => 'doctor', 'unreadCount' => 0])
@section('title', 'Ordonnance')
@section('subtitle', 'Patient : '.$examen->last_name.' '.$examen->first_name)

@section('content')
    <div class="btn-row">
        <a class="btn btn--sm btn--outline" href="{{ route('comptes-rendus.edit', $examen->id) }}">← Retour au compte rendu</a>
    </div>

    @if ($errors->any())
        <x-alert type="danger" title="À corriger">
            @foreach ($errors->all() as $erreur) <span>{{ $erreur }}</span><br> @endforeach
        </x-alert>
    @endif

    <div class="grid grid--2" style="align-items: start">
        <section class="card">
            <form method="POST" action="{{ route('ordonnances.store', $examen->id) }}">
                @csrf
                <div class="field">
                    <label for="patient">Patient</label>
                    <input id="patient" type="text" value="{{ $examen->last_name }} {{ $examen->first_name }}" readonly>
                </div>
                <div class="field">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        @foreach (['Traitement', 'Préparation à un examen', 'Examen complémentaire'] as $type)
                            <option @selected(old('type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="lignes">Lignes de prescription (une par ligne)</label>
                    <textarea id="lignes" name="lignes" required>{{ old('lignes') }}</textarea>
                    <div id="liste-lignes" class="stack" hidden></div>
                </div>
                <p><button class="btn btn--sm btn--outline" type="button" id="ajouter-ligne" hidden>+ Ajouter une ligne</button></p>
                <div class="field">
                    <label for="comment">Commentaire pour le patient</label>
                    <textarea id="comment" name="comment" placeholder="Conseils, précautions…">{{ old('comment') }}</textarea>
                </div>
                <button class="btn btn--primary" type="submit">Enregistrer l’ordonnance</button>
            </form>
        </section>

        <div class="stack" style="align-content: start">
            <article class="card stack" id="apercu" aria-label="Aperçu de l’ordonnance" hidden>
                <h3>Centre de Radiologie</h3>
                <p>Tanger · le {{ now()->format('d/m/Y') }}</p>
                <p><strong>ORDONNANCE</strong> · <span id="apercu-type"></span></p>
                <p>Patient : {{ $examen->last_name }} {{ $examen->first_name }}</p>
                <ul id="apercu-lignes"></ul>
                <p id="apercu-commentaire" style="white-space: pre-line"></p>
                <p style="text-align: right">Dr. {{ auth()->user()->last_name }} {{ auth()->user()->first_name }}<br>Signature</p>
            </article>

            @forelse ($ordonnances as $o)
                <article class="card stack" style="align-content: start">
                    <h3>{{ $o->type }} · {{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y H:i') }}</h3>
                    <ol>@foreach ($o->lignes as $ligne) <li>{{ $ligne->content }}</li> @endforeach</ol>
                    @if ($o->comment) <p style="white-space: pre-line">{{ $o->comment }}</p> @endif
                    <p><a href="{{ route('pdf.ordonnance', $o->id) }}">Télécharger le PDF</a></p>
                </article>
            @empty
                <section class="card"><p>Aucune ordonnance pour cet examen.</p></section>
            @endforelse
        </div>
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
                champ.className = 'field';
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
            (initiales.length ? initiales : ['']).forEach(ligne);
            zone.hidden = true;
            zone.required = false;
            liste.hidden = ajouter.hidden = document.getElementById('apercu').hidden = false;
            ajouter.addEventListener('click', function () {
                if (liste.children.length < 20) ligne('').focus();
            });
            type.addEventListener('change', apercu);
            commentaire.addEventListener('input', apercu);
            apercu();
        })();
    </script>
@endsection
