@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => 0])
@section('title', 'Mes ordonnances')
@section('subtitle', 'Les ordonnances rédigées par votre médecin.')

@section('content')
    @include('f4.liens-patient')

    <div class="grid grid--2">
        @forelse ($ordonnances as $o)
            <article class="card stack" style="align-content: start">
                <h3>{{ $o->type }} · {{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y') }}</h3>
                <ol>@foreach ($o->lignes as $ligne) <li>{{ $ligne->content }}</li> @endforeach</ol>
                @if ($o->comment) <p style="white-space: pre-line">{{ $o->comment }}</p> @endif
                <p><a href="{{ route('pdf.ordonnance', $o->id) }}">Télécharger le PDF</a></p>
            </article>
        @empty
            <section class="card"><p>Aucune ordonnance pour le moment.</p></section>
        @endforelse
    </div>
@endsection
