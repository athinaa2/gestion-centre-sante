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

    <section class="card stack">
        <h2>{{ $examen->last_name }} {{ $examen->first_name }}</h2>
        <p>{{ $examen->examen }} · {{ \Carbon\Carbon::parse($examen->starts_at)->format('d/m/Y H:i') }}
            @if ($rapport)
                · version {{ $rapport->version }} <x-badge :status="$valide ? 'Validé' : 'Brouillon'" />
            @endif
        </p>
        @if ($piecesJointes->isNotEmpty())
            <p>Ordonnance jointe par le patient :
                @foreach ($piecesJointes as $doc)
                    <a href="{{ route('pieces-jointes.download', $doc->id) }}">{{ $doc->original_name }}</a>
                @endforeach
            </p>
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
@endsection
