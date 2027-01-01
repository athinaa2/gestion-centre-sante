@extends('layouts.app')
@section('title', 'Vérification en deux étapes')

@section('content')
    <h1>Vérification en deux étapes</h1>

    @if ($errors->any())
        <p class="error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('two-factor.login.store') }}">
        @csrf
        <label for="code">Code de votre application</label>
        <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus>
        <label for="recovery_code">Ou un code de secours</label>
        <input id="recovery_code" name="recovery_code" autocomplete="off">
        <button type="submit">Valider</button>
    </form>

    <p><a href="{{ route('login') }}">Retour à la connexion</a></p>
@endsection
