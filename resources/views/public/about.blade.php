@extends('layouts.public')

@section('title', 'À propos')

@php
    $commitments = [
        ['shield-check', 'Qualité des examens', 'Des équipements adaptés à chaque type d’examen et une équipe qualifiée.'],
        ['lock', 'Confidentialité', 'Le secret médical est respecté : chacun n’accède qu’à ses propres données.'],
        ['sliders', 'Simplicité', 'Rendez-vous, rappels et résultats accessibles depuis un espace en ligne.'],
    ];
    $rooms = ['Salle IRM', 'Salle scanner', 'Salle d’échographie', 'Salle d’ostéodensitométrie', 'Salle interventionnelle', 'Salle de mammographie', 'Salle de radiographie', 'Salle d’imagerie dentaire'];
@endphp

@section('hero')
    @include('partials.page-hero', [
        'crumb' => 'À propos',
        'title' => 'À propos du centre',
        'lead' => 'Un centre d’imagerie moderne, pensé pour le confort et la confidentialité des patients.',
    ])
@endsection

@section('content')
    <section class="section" aria-labelledby="centre-title">
        <div class="container split">
            <div>
                <h2 id="centre-title">Notre centre</h2>
                <p>Le Centre de Radiologie de Tanger propose huit types d’examens d’imagerie : IRM, scanner, échographie, ostéodensitométrie, radiologie interventionnelle, mammographie tomosynthèse, radiographie standard et imagerie dentaire.</p>
                <p>Chaque examen est réalisé par une équipe de radiologues et de techniciens, avec une prise de rendez-vous simple et un suivi en ligne.</p>
            </div>
            <div class="photo-slot" role="img" aria-label="Emplacement de la photo de l’équipe">Photo de l’équipe</div>
        </div>
    </section>

    <section class="section section--tint" aria-labelledby="engagements-title">
        <div class="container">
            <h2 id="engagements-title">Nos engagements</h2>
            <p class="section-lead">Ce qui guide notre travail au quotidien.</p>
            <ul class="grid grid--3">
                @foreach ($commitments as [$icon, $title, $text])
                    <li class="card">
                        <span class="card__icon"><x-icon :name="$icon" /></span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section" aria-labelledby="salles-title">
        <div class="container">
            <h2 id="salles-title">Nos salles d’examen</h2>
            <p class="section-lead">Une salle dédiée pour chaque type d’imagerie.</p>
            <ul class="pill-list">
                @foreach ($rooms as $room)
                    <li class="pill">{{ $room }}</li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
