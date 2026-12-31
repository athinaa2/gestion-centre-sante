@extends('layouts.app')

@section('title', 'Infirmiers')

@section('content')
    @include('admin.partials.list', ['title' => 'Infirmiers', 'resource' => 'nurses', 'items' => $items])
@endsection
