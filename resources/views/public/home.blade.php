@extends('layouts.public')

@section('title', 'Accueil')
@section('body_class', 'has-hero-photo')

@php
    // Intitulés repris du catalogue (orthographe définitive à valider avec P2).
    $exams = [
        ['mri', 'IRM', 'Imagerie des tissus mous, sans rayons X.'],
        ['scanner', 'Scanner', 'Coupes détaillées en quelques minutes.'],
        ['ultrasound', 'Échographie', 'Examen par ultrasons, indolore.'],
        ['bone', 'Ostéodensitométrie', 'Mesure de la densité osseuse.'],
        ['needle', 'Radiologie interventionnelle', 'Gestes guidés par l’imagerie.'],
        ['mammography', 'Mammographie Tomosynthèse', 'Dépistage et diagnostic du sein.'],
        ['ribcage', 'Radiographie Standard', 'Os, thorax, articulations.'],
        ['tooth', 'Imagerie Dentaire', 'Panoramique et clichés dentaires.'],
    ];
    $steps = [
        ['Demandez un compte', 'Remplissez le formulaire. L’administrateur valide votre demande.'],
        ['Réservez votre examen', 'Choisissez l’examen, le radiologue et le créneau qui vous conviennent.'],
        ['Consultez vos résultats', 'Téléchargez vos comptes rendus en PDF depuis votre espace.'],
    ];
@endphp

@section('hero')
    {{-- Photo : public/images/hero-centre.jpg (fond défini dans app.css, aucun style en ligne) --}}
    <section class="hero hero--photo" aria-labelledby="hero-title">
         <img class="hero__bg" src="{{ asset('images/hero-centre.jpg') }}" alt="">
        <div class="container hero__content">
            <h1 id="hero-title">L’innovation médicale, pour un avenir en meilleure santé.</h1>
            <p class="lead">L’innovation technologique pour des diagnostics précis et fiables.</p>
            <div class="btn-row">
                <a class="btn btn--primary" href="{{ route('account-requests.create') }}">Demander un compte</a>
                <a class="btn btn--outline-light" href="#examens">Voir nos examens</a>
            </div>
        </div>
    </section>
@endsection

@section('content')
    <section class="section" id="examens" aria-labelledby="examens-title">
        <div class="container">
            <h2 id="examens-title">Nos examens</h2>
            <p class="section-lead">Huit types d’examens d’imagerie réalisés par des radiologues et des techniciens qualifiés.</p>
            <ul class="grid grid--4">
                @foreach ($exams as [$icon, $name, $text])
                    <li class="card">
                        <span class="card__icon"><x-icon :name="$icon" /></span>
                        <h3>{{ $name }}</h3>
                        <p>{{ $text }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section section--tint" aria-labelledby="steps-title">
        <div class="container">
            <h2 id="steps-title">Comment ça marche</h2>
            <p class="section-lead">Trois étapes pour passer votre examen sans attente inutile.</p>
            <ol class="grid grid--3">
                @foreach ($steps as $i => [$title, $text])
                    <li class="card">
                        <span class="card__icon card__icon--number" aria-hidden="true">{{ $i + 1 }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section" aria-labelledby="cta-title">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2 id="cta-title">Prêt à prendre rendez-vous ?</h2>
                    <p>Créez votre espace patient en quelques minutes.</p>
                </div>
                <a class="btn btn--light" href="{{ route('account-requests.create') }}">Demander un compte</a>
            </div>
        </div>
    </section>
@endsection
