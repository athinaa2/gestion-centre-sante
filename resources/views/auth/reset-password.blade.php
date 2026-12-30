@extends('layouts.app')
@section('title', 'Nouveau mot de passe')

@section('content')
    <h1>Nouveau mot de passe</h1>

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" autocomplete="username" required>

        <label for="password">Nouveau mot de passe</label>
        <input id="password" type="password" name="password" autocomplete="new-password" required>

        <label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
