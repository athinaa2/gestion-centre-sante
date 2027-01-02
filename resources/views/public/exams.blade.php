@extends('layouts.public')

@section('title', 'Nos examens')

@section('hero')
    @include('partials.page-hero', [
        'crumb' => 'Examens',
        'title' => 'Nos examens',
        'lead' => 'Durée et préparation de chaque examen. La prise de rendez-vous nécessite un compte patient.',
    ])
@endsection

@section('content')
    <section class="section" aria-label="Liste des examens">
        <div class="container">
            <ul class="grid grid--3">
                @forelse ($exams as $exam)
                    <li class="card">
                        <h2>{{ $exam->name }}</h2>
                        <p><span class="tag">{{ $exam->duration_minutes }} min</span></p>
                        <p class="muted">{{ $exam->preparation ?: 'Aucune préparation particulière.' }}</p>
                    </li>
                @empty
                    <li class="card">Aucun examen disponible.</li>
                @endforelse
            </ul>
        </div>
    </section>
@endsection
