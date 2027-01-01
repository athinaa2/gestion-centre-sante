@extends('layouts.app')
@section('title', 'Double authentification')

@section('content')
    @php($user = auth()->user())
    <h1>Double authentification</h1>

    @if ($errors->confirmTwoFactorAuthentication->any())
        <p class="error" role="alert">{{ $errors->confirmTwoFactorAuthentication->first() }}</p>
    @endif

    @if (! $user->two_factor_secret)
        <p>Protégez votre compte avec un code affiché par une application d’authentification.</p>
        <form method="POST" action="{{ route('two-factor.enable') }}">
            @csrf
            <button type="submit">Activer</button>
        </form>
    @elseif (! $user->two_factor_confirmed_at)
        <p>1. Scannez ce code avec votre application.</p>
        <div>{!! $user->twoFactorQrCodeSvg() !!}</div>
        <form method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <label for="code">2. Saisissez le code à 6 chiffres</label>
            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required>
            <button type="submit">Confirmer</button>
        </form>
    @else
        <p class="success" role="status">La double authentification est activée.</p>

        @if (in_array(session('status'), ['two-factor-authentication-confirmed', 'recovery-codes-generated']))
            <p>Notez ces codes de secours dans un endroit sûr. Chacun ne sert qu’une fois.</p>
            <ul>
                @foreach ($user->recoveryCodes() as $code)
                    <li><code>{{ $code }}</code></li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">
            @csrf
            <button type="submit">Générer de nouveaux codes de secours</button>
        </form>
    @endif

    @if ($user->two_factor_secret)
        <form method="POST" action="{{ route('two-factor.disable') }}">
            @csrf
            @method('DELETE')
            <button type="submit">Désactiver</button>
        </form>
    @endif

    <p><a href="{{ route('home') }}">Retour</a></p>
@endsection
