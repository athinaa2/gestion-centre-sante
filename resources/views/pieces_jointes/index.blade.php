<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Joindre une ordonnance</title>
</head>
<body>
    <p><a href="{{ route('mes-comptes-rendus.index') }}">Mes comptes rendus</a></p>
    <h1>Joindre une ordonnance</h1>
    <p>Formats acceptés : PDF, JPG ou PNG, 5 Mo maximum.</p>

    @if (session('status'))
        <p role="status"><strong>{{ session('status') }}</strong></p>
    @endif
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach
        </ul>
    @endif

    @forelse ($rendezVous as $rdv)
        <h2>{{ $rdv->examen }} · {{ \Carbon\Carbon::parse($rdv->starts_at)->format('d/m/Y H:i') }}</h2>
        <ul>
            @foreach ($documents->get($rdv->id, []) as $doc)
                <li><a href="{{ route('pieces-jointes.download', $doc->id) }}">{{ $doc->original_name }}</a></li>
            @endforeach
        </ul>
        <form method="POST" action="{{ route('pieces-jointes.store', $rdv->id) }}" enctype="multipart/form-data">
            @csrf
            <label for="fichier-{{ $rdv->id }}">Fichier</label>
            <input id="fichier-{{ $rdv->id }}" type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" required>
            <button type="submit">Envoyer</button>
        </form>
    @empty
        <p>Aucun rendez-vous.</p>
    @endforelse
</body>
</html>
