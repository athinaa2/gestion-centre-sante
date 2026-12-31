<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comptes rendus</title>
</head>
<body>
    <h1>Comptes rendus</h1>

    <table border="1" cellpadding="8">
        <tr><th>Date</th><th>Patient</th><th>Examen</th><th>État</th><th>Action</th></tr>
        @forelse ($examens as $examen)
            <tr>
                <td>{{ \Carbon\Carbon::parse($examen->starts_at)->format('d/m/Y H:i') }}</td>
                <td>{{ $examen->last_name }} {{ $examen->first_name }}</td>
                <td>{{ $examen->examen }}</td>
                <td>{{ ['draft' => 'Brouillon', 'validated' => 'Validé'][$examen->statut] ?? 'À rédiger' }}</td>
                <td><a href="{{ route('comptes-rendus.edit', $examen->id) }}">Ouvrir</a></td>
            </tr>
        @empty
            <tr><td colspan="5">Aucun examen.</td></tr>
        @endforelse
    </table>

    <p>
        @if ($examens->previousPageUrl()) <a href="{{ $examens->previousPageUrl() }}">← Précédent</a> @endif
        @if ($examens->nextPageUrl()) <a href="{{ $examens->nextPageUrl() }}">Suivant →</a> @endif
    </p>
</body>
</html>
