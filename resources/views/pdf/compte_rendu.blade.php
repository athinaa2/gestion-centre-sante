@extends('pdf.layout')

@section('reference', 'CR-'.str_pad($rapport->appointment_id, 5, '0', STR_PAD_LEFT).'-V'.$rapport->version)

@section('contenu')
    <h1>Compte rendu radiologique</h1>

    <table class="infos">
        <tr><td class="libelle">Patient</td><td>{{ $patient }}</td></tr>
        <tr><td class="libelle">Examen</td><td>{{ $rapport->examen }}</td></tr>
        <tr><td class="libelle">Date</td><td>{{ \Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y H:i') }}</td></tr>
        <tr><td class="libelle">Médecin</td><td>Dr. {{ $medecin }}</td></tr>
        @if ($rapport->validated_at)
            <tr><td class="libelle">Validé le</td><td>{{ \Carbon\Carbon::parse($rapport->validated_at)->format('d/m/Y H:i') }}</td></tr>
        @endif
    </table>

    @foreach (['indication' => 'Indication', 'technique' => 'Technique', 'findings' => 'Résultats', 'conclusion' => 'Conclusion'] as $champ => $libelle)
        <h2>{{ $libelle }}</h2>
        <div>{!! nl2br(e($rapport->$champ)) !!}</div>
    @endforeach
@endsection
