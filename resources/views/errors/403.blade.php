@extends('layouts.auth')

@section('title', 'Accès non autorisé')
@section('panel_badge', 'Erreur 403')
@section('panel_title', 'Cette page ne vous est pas accessible.')
@section('panel_text', 'Chaque profil n’accède qu’à ses propres données.')
@section('hide_badge', '1')

@section('content')
    <div class="state-block">
        <p class="error-code">403</p>
        <h1>Accès non autorisé</h1>
        <p class="auth-lead">Vous n’avez pas les droits pour consulter cette page. Cette tentative peut être enregistrée dans le journal.</p>

        {{-- Remplacer url('/') par la route du tableau de bord du rôle une fois les pages connectées en place. --}}
        <a class="btn btn--primary btn--block" href="{{ url('/') }}">Retour à mon espace</a>

        <form class="state-block__secondary" method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
            @csrf
            <button class="link-button" type="submit">Se déconnecter</button>
        </form>
    </div>
@endsection
