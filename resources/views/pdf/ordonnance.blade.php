@extends('pdf.layout')

@section('reference', 'ORD-'.str_pad($ordonnance->id, 5, '0', STR_PAD_LEFT))

@section('contenu')
    <h1>Ordonnance</h1>

    <table class="infos">
        <tr><td class="libelle">Patient</td><td>{{ $patient }}</td></tr>
        <tr><td class="libelle">Type</td><td>{{ $ordonnance->type }}</td></tr>
        <tr><td class="libelle">Date</td><td>{{ \Carbon\Carbon::parse($ordonnance->created_at)->format('d/m/Y') }}</td></tr>
        <tr><td class="libelle">Médecin</td><td>Dr. {{ $medecin }}</td></tr>
    </table>

    <h2>Prescription</h2>
    <table class="lignes">
        @foreach ($lignes as $ligne)
            <tr><td class="numero">{{ $loop->iteration }}</td><td>{{ $ligne->content }}</td></tr>
        @endforeach
    </table>

    @if ($ordonnance->comment)
        <h2>Commentaire</h2>
        <div>{!! nl2br(e($ordonnance->comment)) !!}</div>
    @endif
@endsection
