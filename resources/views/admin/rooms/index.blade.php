@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', 'Salles')

@section('content')
    @include('admin.partials.list', ['title' => 'Salles', 'resource' => 'rooms', 'items' => $items])
@endsection
