<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes comptes rendus</title>
</head>
<body>
    <p><a href="{{ route('pieces-jointes.index') }}">Joindre une ordonnance</a></p>
    <h1>Mes comptes rendus</h1>

    <ul>
        @forelse ($rapports as $rapport)
            <li>
                <a href="{{ route('mes-comptes-rendus.show', $rapport->appointment_id) }}">{{ $rapport->examen }}</a>
                · {{ \Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y') }}
            </li>
        @empty
            <li>Aucun compte rendu disponible pour le moment.</li>
        @endforelse
    </ul>
</body>
</html>
