@extends('layouts.dashboard', ['role' => 'patient', 'unreadCount' => 0])
@section('title', 'Joindre une ordonnance')
@section('subtitle', 'PDF, JPG ou PNG, 5 Mo maximum.')

@section('content')
    @include('f4.liens-patient')

    @if ($errors->any())
        <x-alert type="danger" title="À corriger">
            @foreach ($errors->all() as $erreur) <span>{{ $erreur }}</span><br> @endforeach
        </x-alert>
    @endif

    @forelse ($rendezVous as $rdv)
        <section class="card stack">
            <h2>{{ $rdv->examen }} · {{ \Carbon\Carbon::parse($rdv->starts_at)->format('d/m/Y H:i') }}</h2>
            @foreach ($documents->get($rdv->id, []) as $doc)
                <p><a href="{{ route('pieces-jointes.download', $doc->id) }}">{{ $doc->original_name }}</a></p>
            @endforeach
            <form method="POST" action="{{ route('pieces-jointes.store', $rdv->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label for="fichier-{{ $rdv->id }}">Fichier</label>
                    <input id="fichier-{{ $rdv->id }}" type="file" name="fichier" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>
                <button class="btn btn--primary" type="submit">Envoyer</button>
            </form>
        </section>
    @empty
        <section class="card"><p>Aucun rendez-vous.</p></section>
    @endforelse
@endsection
