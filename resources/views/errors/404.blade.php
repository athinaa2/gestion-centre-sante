@extends('layouts.auth')

@section('title', 'Page introuvable')
@section('panel_badge', 'Erreur 404')
@section('panel_title', 'Nous n’avons pas trouvé cette page.')
@section('panel_text', 'Retournez à l’accueil pour continuer.')
@section('hide_badge', '1')

@section('content')
    <div class="state-block">
        <p class="error-code">404</p>
        <h1>Page introuvable</h1>
        <p class="auth-lead">La page demandée n’existe pas ou a été déplacée.</p>

        <a class="btn btn--primary btn--block" href="{{ url('/') }}">Retour à l’accueil</a>
    </div>
@endsection
