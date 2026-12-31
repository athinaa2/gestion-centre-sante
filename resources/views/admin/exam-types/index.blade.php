@extends('layouts.app')

@section('title', 'Types d’examen')

@section('content')
    @include('admin.partials.list', ['title' => 'Types d’examen', 'resource' => 'exam-types', 'items' => $items])
@endsection
