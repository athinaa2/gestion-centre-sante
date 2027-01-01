{{-- Barre de navigation du PATIENT. Variables héritées : $unreadCount --}}
@php
    // [nom de route, libellé, compteur (facultatif), texte du compteur]
    $items = [
        ['patient.dashboard', 'Tableau de bord'],
        ['patient.doctors.index', 'Médecins'],
        ['patient.appointments.create', 'Prendre rendez-vous'],
        ['patient.appointments.index', 'Mes rendez-vous'],
        ['patient.record', 'Mon dossier'],
        ['notifications.index', 'Notifications', $unreadCount, 'non lues'],
        ['incidents.create', 'Signaler un problème'],
    ];
@endphp
<header class="topnav-wrap">
    <div class="topnav">
        <a class="topnav__brand" href="{{ route('home') }}" aria-label="Centre de Radiologie, retour à l’accueil">
            <x-icon name="logo" class="topnav__logo" />
            <span class="topnav__brand-text">Centre de Radiologie</span>
        </a>

        <button class="burger topnav__burger" type="button" data-menu-toggle aria-controls="topnav-menu" aria-expanded="false" aria-label="Ouvrir le menu">
            <x-icon name="menu" class="burger__open" />
            <x-icon name="close" class="burger__close" />
        </button>

        <div class="topnav__menu" id="topnav-menu">
            <nav class="topnav__nav" aria-label="Menu principal">
                <ul>
                    @foreach ($items as $item)
                        @php
                            [$routeName, $label] = $item;
                            $count = $item[2] ?? null;
                            $countLabel = $item[3] ?? '';
                            $url = Route::has($routeName) ? route($routeName) : '#';
                            $current = request()->routeIs($routeName, $routeName.'.*');
                        @endphp
                        <li>
                            <a class="topnav__link" href="{{ $url }}" @if ($current) aria-current="page" @endif>
                                {{ $label }}
                                @if ($count)
                                    <span class="topnav__count">{{ $count }}<span class="visually-hidden"> {{ $countLabel }}</span></span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form class="topnav__logout" method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                @csrf
                <button class="topnav__logout-btn" type="submit" aria-label="Se déconnecter">
                    <x-icon name="logout" />
                    <span class="topnav__logout-text" aria-hidden="true">Se déconnecter</span>
                </button>
            </form>
        </div>
    </div>
</header>
