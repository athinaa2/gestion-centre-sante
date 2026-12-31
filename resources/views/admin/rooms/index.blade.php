@extends('layouts.app')

@section('title', 'Salles')

@section('content')
    @include('admin.partials.list', ['title' => 'Salles', 'resource' => 'rooms', 'items' => $items])
@endsection
