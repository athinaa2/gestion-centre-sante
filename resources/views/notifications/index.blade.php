@extends('layouts.dashboard', ['role' => auth()->user()->role === 'nurse' ? 'technician' : auth()->user()->role])

@section('title', 'Notifications')

@section('content')
    <h1>Notifications</h1>

    <form method="POST" action="{{ route('notifications.read') }}">
        @csrf
        <button class="btn btn--outline btn--sm" type="submit">Tout marquer comme lu</button>
    </form>

    <ul class="card stack">
        @forelse ($notifications as $notification)
            <li>
                @unless ($notification->read_at)<strong class="tag">Nouveau</strong>@endunless
                {{ $notification->message }}
                <span class="muted">{{ $notification->created_at?->format('d/m/Y H:i') }}</span>
            </li>
        @empty
            <li>Aucune notification.</li>
        @endforelse
    </ul>

    <div class="btn-row">
        @if ($notifications->previousPageUrl())<a class="btn btn--outline btn--sm" href="{{ $notifications->previousPageUrl() }}">Précédent</a>@endif
        @if ($notifications->nextPageUrl())<a class="btn btn--outline btn--sm" href="{{ $notifications->nextPageUrl() }}">Suivant</a>@endif
    </div>
@endsection
