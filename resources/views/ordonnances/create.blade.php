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

    <div class="grid grid--2">
        <section class="card">
            <form method="POST" action="{{ route('ordonnances.store', $examen->id) }}">
                @csrf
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
                </div>
                <div class="field">
                    <label for="comment">Commentaire pour le patient</label>
                    <textarea id="comment" name="comment" placeholder="Conseils, précautions…">{{ old('comment') }}</textarea>
                </div>
                <button class="btn btn--primary" type="submit">Enregistrer l’ordonnance</button>
            </form>
        </section>

        <div class="stack" style="align-content: start">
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
@endsection
