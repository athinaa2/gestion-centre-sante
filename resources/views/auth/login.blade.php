@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
    <h1>Connexion</h1>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>

        <button type="submit">Se connecter</button>
    </form>

    <p><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
@endsection
