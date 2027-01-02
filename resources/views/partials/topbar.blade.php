{{-- Variables héritées de layouts/app : $nav, $profile, $unreadCount --}}
@php
    $notificationsUrl = Route::has('notifications.index') ? route('notifications.index') : '#';
    $profileUrl = Route::has('account.profile') ? route('account.profile') : '#';
    $today = ucfirst(now()->locale('fr')->isoFormat($role === 'doctor' ? 'D MMM YYYY' : 'ddd D MMM YYYY'));
@endphp
<header class="topbar">
    {{-- Le patient a son burger dans sa barre de navigation (topnav-patient) --}}
    @if ($nav !== 'topbar')
        <button class="burger topbar__burger" type="button" data-menu-toggle aria-controls="app-sidebar" aria-expanded="false" aria-label="Ouvrir le menu">
            <x-icon name="menu" class="burger__open" />
            <x-icon name="close" class="burger__close" />
        </button>
    @endif

    <div class="topbar__title">
        <h1>@yield('title', 'Espace')</h1>
        @hasSection('subtitle')
            <p>@yield('subtitle')</p>
        @endif
    </div>

    <div class="topbar__tools">
        @if ($profile['search'])
            <form class="search-pill" role="search" method="GET" action="{{ url()->current() }}">
                <label class="visually-hidden" for="topbar-search">{{ $profile['search'] }}</label>
                <x-icon name="search" />
                <input id="topbar-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ $profile['search'] }}" autocomplete="off">
            </form>
            <time class="date-pill" datetime="{{ now()->toDateString() }}">{{ $today }}</time>
        @endif

        <a class="icon-button" href="{{ $notificationsUrl }}" aria-label="Notifications, {{ $unreadCount }} non lues">
            <x-icon name="bell" />
            @if ($unreadCount > 0)
                <span class="icon-button__count" aria-hidden="true">{{ $unreadCount }}</span>
            @endif
        </a>

        <a class="user-pill" href="{{ $profileUrl }}">
            <span class="avatar avatar--xs"><x-icon :name="$profile['icon']" /></span>
            <span class="user-pill__name">{{ $profile['pill'] }}</span>
            <span class="visually-hidden">: mon profil</span>
        </a>
    </div>
</header>
