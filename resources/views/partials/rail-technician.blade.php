{{--
    Colonne d'icônes du TECHNICIEN.
    - Chaque lien a un aria-label (et aria-current="page" sur la page courante).
    - La bulle (.rail-link__label) s'affiche au survol ET au focus clavier (CSS) ; Échap la masque (rail-tooltips.js).
    - Sous 1024 px, la colonne devient un panneau ouvert par le burger (les libellés restent visibles).
--}}
@php
    // Données factices (PRODUCTION : compteur = rendez-vous du jour du technicien connecté).
    $items = [
        ['technician.dashboard', 'Tableau de bord', 'home'],
        ['technician.agenda', 'Agenda du jour', 'calendar-plus', 6, 'rendez-vous'],
        ['technician.patients', 'Mes patients', 'user'],
        ['technician.prepare', 'Préparer un patient', 'clipboard'],
        ['technician.vitals', 'Saisie des constantes', 'pulse'],
        ['technician.patient-record', 'Dossiers patients', 'document'],
        ['incidents.create', 'Signaler un incident', 'alert'],
    ];
@endphp
<aside class="app-rail" id="app-sidebar" aria-label="Espace technicien">
    <a class="app-rail__logo" href="{{ route('home') }}" aria-label="Centre de Radiologie, retour à l’accueil">
        <x-icon name="logo" />
        <span class="app-rail__brand" aria-hidden="true">Centre de Radiologie</span>
    </a>

    <nav class="app-rail__nav" aria-label="Menu principal">
        <ul>
            @foreach ($items as $item)
                @php
                    [$routeName, $label, $icon] = $item;
                    $count = $item[3] ?? null;
                    $countLabel = $item[4] ?? '';
                    $url = Route::has($routeName) ? route($routeName) : '#';
                    $current = request()->routeIs($routeName, $routeName.'.*');
                @endphp
                <li>
                    <a class="rail-link" href="{{ $url }}" aria-label="{{ $label }}{{ $count ? ', '.$count.' '.$countLabel : '' }}" @if ($current) aria-current="page" @endif>
                        <span class="rail-link__icon"><x-icon :name="$icon" /></span>
                        @if ($count)
                            <span class="rail-link__count" aria-hidden="true">{{ $count }}</span>
                        @endif
                        <span class="rail-link__label" aria-hidden="true">{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <form class="app-rail__logout" method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
        @csrf
        <button class="rail-link" type="submit" aria-label="Se déconnecter">
            <span class="rail-link__icon"><x-icon name="logout" /></span>
            <span class="rail-link__label" aria-hidden="true">Se déconnecter</span>
        </button>
    </form>
</aside>
