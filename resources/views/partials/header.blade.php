@php
    $links = [
        ['home', 'Accueil'],
        ['about', 'À propos'],
        ['doctors', 'Médecins'],
        ['contact', 'Contact'],
    ];
@endphp
<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Centre de Radiologie, accueil">
            <x-icon name="logo" class="brand__icon" />
            <span class="brand__text">
                <span class="brand__name">Centre de Radiologie</span>
                <span class="brand__sub">Imagerie médicale · Tanger</span>
            </span>
        </a>

        <button class="burger" type="button" data-menu-toggle aria-controls="site-menu" aria-expanded="false" aria-label="Ouvrir le menu">
            <x-icon name="menu" class="burger__open" />
            <x-icon name="close" class="burger__close" />
        </button>

        <div class="site-menu" id="site-menu">
            <nav class="site-nav" aria-label="Navigation principale">
                <ul>
                    @foreach ($links as [$route, $label])
                        <li>
                            <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="site-actions">
                <a class="btn btn--outline btn--sm" href="{{ route('login') }}">Se connecter</a>
                <a class="btn btn--primary btn--sm" href="{{ route('account-requests.create') }}">Demander un compte</a>
            </div>
        </div>
    </div>
</header>
