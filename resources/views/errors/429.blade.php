@extends('layouts.auth')

@section('title', 'Trop de requêtes')
@section('panel_badge', 'Erreur 429')
@section('panel_title', 'Trop de requêtes en peu de temps.')
@section('panel_text', 'Patientez un instant avant de réessayer.')
@section('hide_badge', '1')

@section('content')
    <div class="state-block">
        <p class="error-code">429</p>
        <h1>Trop de requêtes</h1>
        <p class="auth-lead">Vous avez effectué trop de tentatives en peu de temps. Patientez quelques minutes, puis réessayez.</p>

        <a class="btn btn--primary btn--block" href="{{ url('/') }}">Retour à l’accueil</a>
    </div>
@endsection
