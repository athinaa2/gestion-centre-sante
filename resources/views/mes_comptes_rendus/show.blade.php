<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Compte rendu</title>
</head>
<body>
    <p><a href="{{ route('mes-comptes-rendus.index') }}">← Mes comptes rendus</a></p>
    <h1>{{ $rapport->examen }}</h1>
    <p>Examen du {{ \Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y H:i') }}</p>

    <p><a href="{{ route('pdf.compte-rendu', request()->route('appointment')) }}">Télécharger le PDF</a></p>

    @foreach (['indication' => 'Indication', 'technique' => 'Technique', 'findings' => 'Résultats', 'conclusion' => 'Conclusion'] as $champ => $libelle)
        <h2>{{ $libelle }}</h2>
        <p style="white-space: pre-line">{{ $rapport->$champ }}</p>
    @endforeach
</body>
</html>
