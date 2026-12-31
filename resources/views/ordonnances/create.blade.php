<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ordonnance</title>
</head>
<body>
    <p><a href="{{ route('comptes-rendus.edit', $examen->id) }}">← Retour au compte rendu</a></p>
    <h1>Ordonnance : {{ $examen->last_name }} {{ $examen->first_name }}</h1>

    @if (session('status'))
        <p role="status"><strong>{{ session('status') }}</strong></p>
    @endif
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('ordonnances.store', $examen->id) }}">
        @csrf
        <p><label for="type">Type</label><br>
            <select id="type" name="type">
                @foreach (['Traitement', 'Préparation à un examen', 'Examen complémentaire'] as $type)
                    <option @selected(old('type') === $type)>{{ $type }}</option>
                @endforeach
            </select></p>
        <p><label for="lignes">Prescriptions (une par ligne)</label><br>
            <textarea id="lignes" name="lignes" rows="6" cols="80" required>{{ old('lignes') }}</textarea></p>
        <p><label for="comment">Commentaire pour le patient</label><br>
            <textarea id="comment" name="comment" rows="3" cols="80">{{ old('comment') }}</textarea></p>
        <button type="submit">Enregistrer l’ordonnance</button>
    </form>

    <h2>Ordonnances de cet examen</h2>
    @forelse ($ordonnances as $o)
        <h3>{{ $o->type }} · {{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y H:i') }}</h3>
        <ol>@foreach ($o->lignes as $ligne) <li>{{ $ligne->content }}</li> @endforeach</ol>
        @if ($o->comment) <p>{{ $o->comment }}</p> @endif
        <p><a href="{{ route('pdf.ordonnance', $o->id) }}">Télécharger le PDF</a></p>
    @empty
        <p>Aucune ordonnance.</p>
    @endforelse
</body>
</html>
