@extends('layouts.app')
@section('title', 'Mon espace')

@section('content')
    <h1>Bonjour {{ auth()->user()->name }}</h1>
    <p>Vous êtes connecté.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Se déconnecter</button>
    </form>
@endsection
