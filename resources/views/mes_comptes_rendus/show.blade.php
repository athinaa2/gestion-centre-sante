@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => 0])
@section('title', 'Compte rendu')
@section('subtitle', $rapport->examen.' du '.\Carbon\Carbon::parse($rapport->starts_at)->format('d/m/Y H:i'))

@section('content')
    @include('f4.liens-patient')

    <div class="btn-row">
        <a class="btn btn--sm btn--primary" href="{{ route('pdf.compte-rendu', request()->route('appointment')) }}">Télécharger le PDF</a>
    </div>

    <article class="card stack">
        @foreach (['indication' => 'Indication', 'technique' => 'Technique', 'findings' => 'Résultats', 'conclusion' => 'Conclusion'] as $champ => $libelle)
            <h3>{{ $libelle }}</h3>
            <p style="white-space: pre-line">{{ $rapport->$champ }}</p>
        @endforeach
    </article>

    @if ($resultats->isNotEmpty())
        <section class="card stack">
            <h2>Fichiers de résultat</h2>
            @foreach ($resultats as $doc)
                <p><a href="{{ route('resultats.download', $doc->id) }}">{{ $doc->original_name }}</a></p>
            @endforeach
        </section>
    @endif
@endsection
