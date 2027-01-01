@extends('layouts.dashboard', ['role' => 'admin'])

@section('title', 'Services')

@section('content')
    @include('admin.partials.list', ['title' => 'Services', 'resource' => 'services', 'items' => $items])
@endsection
