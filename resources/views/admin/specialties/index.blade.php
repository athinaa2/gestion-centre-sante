@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', 'Spécialités')

@section('content')
    @include('admin.partials.list', ['title' => 'Spécialités', 'resource' => 'specialties', 'items' => $specialties])
@endsection
