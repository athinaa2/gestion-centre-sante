@extends('layouts.app')
@section('title', 'Changer le mot de passe')

@section('content')
    <h1>Changer le mot de passe</h1>

    @if (session('status') === 'password-updated')
        <p class="success" role="status">Mot de passe modifié.</p>
    @endif

    @if ($errors->updatePassword->any())
        <p class="error" role="alert">{{ $errors->updatePassword->first() }}</p>
    @endif

    <form method="POST" action="{{ route('user-password.update') }}">
        @csrf
        @method('PUT')

        <label for="current_password">Mot de passe actuel</label>
        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>

        <label for="password">Nouveau mot de passe</label>
        <input id="password" type="password" name="password" autocomplete="new-password" required>

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>

        <button type="submit">Modifier</button>
    </form>

    <p><a href="{{ route('home') }}">Retour</a></p>
@endsection
