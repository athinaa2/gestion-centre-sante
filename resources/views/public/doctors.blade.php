@extends('layouts.public')

@section('title', 'Nos médecins')


@section('hero')
    @include('partials.page-hero', [
        'crumb' => 'Médecins',
        'title' => 'Nos médecins',
        'lead' => 'Consultez nos radiologues et leurs spécialités. La prise de rendez-vous nécessite un compte patient.',
    ])
@endsection

@section('content')
    <section class="section" aria-label="Liste des médecins">
        <div class="container" data-doctors-filter>
            <p><a class="btn btn--outline btn--sm" href="{{ route('exams') }}">Voir les examens proposés</a></p>

            <div class="filters" role="group" aria-label="Filtrer par spécialité">
                <button class="pill pill--button" type="button" data-filter="all" aria-pressed="true">Toutes</button>
                @foreach ($specialties as $key => $label)
                    <button class="pill pill--button" type="button" data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>
                @endforeach
            </div>

            <p class="visually-hidden" role="status" data-filter-status></p>

            <ul class="grid grid--3" data-doctors-list>
                @foreach ($doctors as $doctor)
                    <li class="card doctor-card" data-specialty="{{ $doctor->specialty_id }}">
                        <span class="avatar"><x-icon name="user" /></span>
                        <h2 class="doctor-card__name">Dr. {{ $doctor->name }}</h2>
                        <p><span class="tag">{{ $doctor->specialty->name }}</span></p>
                        <p class="muted">
                            @if ($doctor->availabilities->isEmpty())
                                Horaires non renseignés
                            @else
                                Disponible : {{ $doctor->availabilities->pluck('weekday')->unique()->sort()->map(fn ($day) => [1 => 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.', 'dim.'][$day])->join(', ') }}
                            @endif
                        </p>
                    </li>
                @endforeach
            </ul>

            <p class="empty-state" data-empty hidden>Aucun médecin pour cette spécialité.</p>
        </div>
    </section>
@endsection
