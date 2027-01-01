@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', 'Médecins')

@section('content')
    @include('admin.partials.list', ['title' => 'Médecins', 'resource' => 'doctors', 'items' => $items])
@endsection
