@extends('layouts.app')
@section('title', 'Confirmation')

@section('content')
    <h1>Confirmez votre mot de passe</h1>

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('password.confirm.store') }}">
        @csrf
        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required autofocus>
        <button type="submit">Confirmer</button>
    </form>
@endsection
