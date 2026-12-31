<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Compte rendu</title>
</head>
<body>
    <p><a href="{{ route('comptes-rendus.index') }}">← Retour à la liste</a></p>
    <p><a href="{{ route('ordonnances.create', $examen->id) }}">Rédiger une ordonnance</a></p>
    <h1>Compte rendu : {{ $examen->last_name }} {{ $examen->first_name }}</h1>
    <p>{{ $examen->examen }} · {{ \Carbon\Carbon::parse($examen->starts_at)->format('d/m/Y H:i') }}
        @if ($rapport) · version {{ $rapport->version }} @endif
    </p>

    @if ($piecesJointes->isNotEmpty())
        <h2>Ordonnance jointe par le patient</h2>
        <ul>
            @foreach ($piecesJointes as $doc)
                <li><a href="{{ route('pieces-jointes.download', $doc->id) }}">{{ $doc->original_name }}</a></li>
            @endforeach
        </ul>
    @endif

    @if (session('status'))
        <p role="status"><strong>{{ session('status') }}</strong></p>
    @endif
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach
        </ul>
    @endif

    @php($valide = $rapport?->status === 'validated')

    <form method="POST" action="{{ route('comptes-rendus.save', $examen->id) }}">
        @csrf
        @foreach (['indication' => 'Indication', 'technique' => 'Technique', 'findings' => 'Résultats', 'conclusion' => 'Conclusion'] as $champ => $libelle)
            <p>
                <label for="{{ $champ }}">{{ $libelle }}</label><br>
                <textarea id="{{ $champ }}" name="{{ $champ }}" rows="5" cols="80" maxlength="5000" @readonly($valide)>{{ old($champ, $rapport?->$champ) }}</textarea>
            </p>
        @endforeach

        @unless ($valide)
            <button type="submit" name="action" value="brouillon">Enregistrer le brouillon</button>
            <button type="submit" name="action" value="valider">Valider et signer</button>
        @endunless
    </form>

    @if ($valide)
        <p><a href="{{ route('pdf.compte-rendu', $examen->id) }}">Télécharger le PDF</a></p>
        <p>Un compte rendu validé n’est plus modifiable.</p>
        <form method="POST" action="{{ route('comptes-rendus.corriger', $examen->id) }}">
            @csrf
            <button type="submit">Créer une version corrigée</button>
        </form>
    @endif
</body>
</html>
