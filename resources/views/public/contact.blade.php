@extends('layouts.public')

@section('title', 'Contact')

@section('hero')
    @include('partials.page-hero', [
        'crumb' => 'Contact',
        'title' => 'Contactez-nous',
        'lead' => 'Une question sur nos examens ou sur la prise de rendez-vous ? Écrivez-nous.',
    ])
@endsection

@section('content')
    <section class="section" aria-labelledby="message-title">
        <div class="container contact-grid">
            {{-- Formulaire visuel uniquement : aucune route ni table pour ces messages pour l’instant. --}}
            <form class="card form-card" method="post" action="{{ route('contact') }}" data-demo-form novalidate>
                @csrf
                <h2 id="message-title">Envoyer un message</h2>

                <div class="form-row">
                    <div class="field">
                        <label for="contact-name">Nom</label>
                        <input id="contact-name" name="name" type="text" autocomplete="name" placeholder="Votre nom" required>
                    </div>
                    <div class="field">
                        <label for="contact-phone">Téléphone</label>
                        <input id="contact-phone" name="phone" type="tel" autocomplete="tel" placeholder="06 00 00 00 00">
                    </div>
                </div>

                <div class="field">
                    <label for="contact-email">Adresse e-mail</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="nom@exemple.com" required>
                </div>

                <div class="field">
                    <label for="contact-message">Message</label>
                    <textarea id="contact-message" name="message" rows="5" placeholder="Votre message" aria-describedby="contact-warning" required></textarea>
                </div>

                <p class="form-hint" id="contact-warning">N’envoyez pas de données médicales par ce formulaire.</p>
                <p class="form-status" role="status" data-form-status></p>

                <button class="btn btn--primary" type="submit">Envoyer <x-icon name="arrow" /></button>
            </form>

            <div class="info-stack">
                <div class="info-card">
                    <h2><x-icon name="phone" /> Téléphone</h2>
                    <p>[+212 5 39 00 00 00]</p>
                </div>
                <div class="info-card">
                    <h2><x-icon name="mail" /> E-mail</h2>
                    <p>[contact@centre.ma]</p>
                </div>
                <div class="info-card">
                    <h2><x-icon name="pin" /> Adresse</h2>
                    <p>[Adresse du centre], Tanger</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--tint" aria-labelledby="infos-title">
        <div class="container">
            <h2 id="infos-title">Informations pratiques</h2>
            <p class="section-lead">Horaires d’ouverture et règles de prise de rendez-vous.</p>

            <div class="grid grid--2">
                <div class="card">
                    <h3>Horaires d’ouverture</h3>
                    <dl class="hours">
                        <div><dt>Lundi – vendredi</dt><dd>08:00 – 18:00</dd></div>
                        <div><dt>Samedi</dt><dd>08:00 – 13:00</dd></div>
                        <div><dt>Dimanche</dt><dd>Fermé</dd></div>
                    </dl>
                </div>
                <div class="card">
                    <h3>Règles de rendez-vous</h3>
                    <ul class="bullets">
                        <li>Un compte patient est nécessaire pour réserver.</li>
                        <li>Le radiologue confirme chaque demande.</li>
                        <li>Annulation possible jusqu’à 24 h avant l’examen.</li>
                        <li>Apportez votre prescription et vos anciens examens.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
