@extends('layouts.auth')

@section('title', 'Connexion')
@section('panel_badge', 'Espace patient et équipe')
@section('panel_title', 'Votre santé, un rendez-vous à la fois.')
@section('panel_text', 'Connectez-vous pour réserver vos examens et consulter vos comptes rendus.')
@section('footnote', 'Vos données de santé restent strictement confidentielles.')

@section('content')
    <h1>Connexion</h1>
    <p class="auth-lead">Accédez à votre espace sécurisé.</p>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="nom@exemple.com" required autofocus
                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="email-error" @enderror>
            @error('email')
                <p class="field-error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <div class="password-field">
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Votre mot de passe" required
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @error('password') aria-describedby="password-error" @enderror>
                <button class="password-toggle" type="button" data-password-toggle="password" aria-controls="password" aria-pressed="false" aria-label="Afficher le mot de passe">
                    <x-icon name="eye" class="icon-show" />
                    <x-icon name="eye-off" class="icon-hide" />
                </button>
            </div>
            @error('password')
                <p class="field-error" id="password-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-options">
            <label class="check" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                <span>Se souvenir de moi</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
        </div>

        <button class="btn btn--primary btn--block" type="submit">Se connecter</button>
    </form>

    @if (Route::has('account-requests.create'))
        <p class="auth-switch">Pas encore de compte ? <a href="{{ route('account-requests.create') }}">Demander l’ouverture d’un compte</a></p>
    @endif
@endsection