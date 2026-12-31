@extends('layouts.app')
@section('title', 'Mot de passe oublié')

@section('content')
    <h1>Mot de passe oublié</h1>

    @if (session('status'))
        <p class="success" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        <button type="submit">Envoyer le lien</button>
    </form>

    <p><a href="{{ route('login') }}">Retour à la connexion</a></p>
@endsection
