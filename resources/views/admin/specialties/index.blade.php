@extends('layouts.app')

@section('title', 'Spécialités')

@section('content')
    <h1>Spécialités</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif
    @error('name')
        <p class="error">{{ $message }}</p>
    @enderror

    <p><a href="{{ route('admin.specialties.create') }}">Ajouter une spécialité</a></p>

    <ul>
        @forelse ($specialties as $specialty)
            <li>
                <p>{{ $specialty->name }} ·
                    <a href="{{ route('admin.specialties.edit', $specialty) }}">Modifier</a></p>
                <form method="POST" action="{{ route('admin.specialties.destroy', $specialty) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer {{ $specialty->name }}</button>
                </form>
            </li>
        @empty
            <li>Aucune spécialité.</li>
        @endforelse
    </ul>

    @if ($specialties->previousPageUrl())
        <a href="{{ $specialties->previousPageUrl() }}">Précédent</a>
    @endif
    @if ($specialties->nextPageUrl())
        <a href="{{ $specialties->nextPageUrl() }}">Suivant</a>
    @endif
@endsection
