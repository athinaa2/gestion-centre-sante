@extends('layouts.app')
@section('title', 'Trop de tentatives')

@section('content')
    <h1>Trop de tentatives</h1>
    <p>Patientez une minute avant de réessayer.</p>
    <p><a href="{{ url('/login') }}">Retour à la connexion</a></p>
@endsection
