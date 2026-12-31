@extends('layouts.app')

@section('title', 'Médecins')

@section('content')
    @include('admin.partials.list', ['title' => 'Médecins', 'resource' => 'doctors', 'items' => $items])
@endsection
