@extends('layouts.auth')

@section('title', 'Page expirée')
@section('panel_badge', 'Erreur 419')
@section('panel_title', 'Cette page a expiré.')
@section('panel_text', 'Pour votre sécurité, le formulaire n’est plus valide.')
@section('hide_badge', '1')

@section('content')
    <div class="state-block">
        <p class="error-code">419</p>
        <h1>Page expirée</h1>
        <p class="auth-lead">Votre session ou le formulaire a expiré. Rechargez la page, puis recommencez.</p>

        <a class="btn btn--primary btn--block" href="{{ url()->previous(url('/')) }}">Recharger la page</a>
        <p class="state-block__secondary"><a href="{{ Route::has('login') ? route('login') : url('/') }}">Retour à la connexion</a></p>
    </div>
@endsection
