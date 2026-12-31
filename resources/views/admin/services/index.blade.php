@extends('layouts.app')

@section('title', 'Services')

@section('content')
    @include('admin.partials.list', ['title' => 'Services', 'resource' => 'services', 'items' => $items])
@endsection
