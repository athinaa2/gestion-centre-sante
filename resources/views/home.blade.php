@extends('layouts.app')
@section('title', 'Mon espace')

@section('content')
    <h1>Bonjour {{ auth()->user()->first_name }}</h1>
    <p>Vous êtes connecté.</p>

    <p><a href="{{ route('password.change') }}">Changer mon mot de passe</a></p>

    <p><a href="{{ route('security.two-factor') }}">Double authentification</a></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>
@endsection
