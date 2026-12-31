<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes ordonnances</title>
</head>
<body>
    <p><a href="{{ route('mes-comptes-rendus.index') }}">Mes comptes rendus</a></p>
    <h1>Mes ordonnances</h1>

    @forelse ($ordonnances as $o)
        <h2>{{ $o->type }} · {{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y') }}</h2>
        <ol>@foreach ($o->lignes as $ligne) <li>{{ $ligne->content }}</li> @endforeach</ol>
        @if ($o->comment) <p style="white-space: pre-line">{{ $o->comment }}</p> @endif
        <p><a href="{{ route('pdf.ordonnance', $o->id) }}">Télécharger le PDF</a></p>
    @empty
        <p>Aucune ordonnance pour le moment.</p>
    @endforelse
</body>
</html>
