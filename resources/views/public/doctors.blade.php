@extends('layouts.public')

@section('title', 'Nos médecins')

@php
    // Données factices : à remplacer plus tard par les données de la base (doctors + specialties).
    $specialties = [
        'cross-sectional' => 'Imagerie par coupes (IRM, scanner)',
        'ultrasound' => 'Échographie',
        'women' => 'Imagerie de la femme',
        'interventional' => 'Radiologie interventionnelle',
        'standard' => 'Radiologie standard et osseuse',
        'dental' => 'Imagerie dentaire',
    ];
    $doctors = [
        ['name' => '[Nom Prénom]', 'specialty' => 'cross-sectional'],
        ['name' => '[Nom Prénom]', 'specialty' => 'ultrasound'],
        ['name' => '[Nom Prénom]', 'specialty' => 'women'],
        ['name' => '[Nom Prénom]', 'specialty' => 'interventional'],
        ['name' => '[Nom Prénom]', 'specialty' => 'standard'],
        ['name' => '[Nom Prénom]', 'specialty' => 'dental'],
    ];
@endphp

@section('hero')
    @include('partials.page-hero', [
        'crumb' => 'Médecins',
        'title' => 'Nos médecins',
        'lead' => 'Consultez nos radiologues et leurs spécialités. La prise de rendez-vous nécessite un compte patient.',
    ])
@endsection

@section('content')
    <section class="section" aria-label="Liste des médecins">
        <div class="container" data-doctors-filter>
            <div class="filters" role="group" aria-label="Filtrer par spécialité">
                <button class="pill pill--button" type="button" data-filter="all" aria-pressed="true">Toutes</button>
                @foreach ($specialties as $key => $label)
                    <button class="pill pill--button" type="button" data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>
                @endforeach
            </div>

            <p class="visually-hidden" role="status" data-filter-status></p>

            <ul class="grid grid--3" data-doctors-list>
                @foreach ($doctors as $doctor)
                    <li class="card doctor-card" data-specialty="{{ $doctor['specialty'] }}">
                        <span class="avatar"><x-icon name="user" /></span>
                        <h2 class="doctor-card__name">Dr. {{ $doctor['name'] }}</h2>
                        <p><span class="tag">{{ $specialties[$doctor['specialty']] }}</span></p>
                        <p class="muted">Disponible : lun. – sam. (consultation en lecture seule)</p>
                    </li>
                @endforeach
            </ul>

            <p class="empty-state" data-empty hidden>Aucun médecin pour cette spécialité.</p>
        </div>
    </section>
@endsection
