@extends('layouts.auth')

@section('title', 'Erreur du serveur')
@section('panel_badge', 'Erreur 500')
@section('panel_title', 'Une erreur est survenue.')
@section('panel_text', 'Nous faisons le nécessaire pour la corriger.')
@section('hide_badge', '1')

@section('content')
    <div class="state-block">
        <p class="error-code">500</p>
        <h1>Erreur du serveur</h1>
        <p class="auth-lead">Une erreur inattendue s’est produite. Réessayez dans quelques instants. Si le problème continue, contactez le centre.</p>

        {{-- Volontairement AUCUN détail technique ici : pas de $exception, pas de message, pas de trace. --}}
        <a class="btn btn--primary btn--block" href="{{ url('/') }}">Retour à l’accueil</a>
        <p class="state-block__secondary"><a href="{{ Route::has('contact') ? route('contact') : url('/') }}">Contacter le centre</a></p>
    </div>
@endsection
