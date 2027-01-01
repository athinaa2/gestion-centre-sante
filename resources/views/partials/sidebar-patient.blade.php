{{-- Menu vertical bleu du patient, d'après la maquette. Variable héritée : $unreadCount --}}
<style>
    .app-sidebar--patient { background: linear-gradient(180deg, #3573ba, #1e4e8c); color: #fff; border: 0; }
    .app-sidebar--patient .brand__name, .app-sidebar--patient .brand__sub, .app-sidebar--patient .brand__icon,
    .app-sidebar--patient .sidebar-user__name, .app-sidebar--patient .sidebar-user__role, .app-sidebar--patient .sidebar-heading { color: #fff; }
    .app-sidebar--patient .sidebar-user { background: rgba(255, 255, 255, .16); }
    .app-sidebar--patient .sidebar-user .avatar { background: #fff; color: #1e4e8c; }
    .app-sidebar--patient .nav-link { color: #fff; }
    .app-sidebar--patient .nav-link__icon { background: rgba(255, 255, 255, .14); color: #fff; }
    .app-sidebar--patient .nav-link:hover { background: rgba(255, 255, 255, .12); }
    .app-sidebar--patient .nav-link[aria-current='page'] { background: #fff; color: #1e3a5f; }
    .app-sidebar--patient .nav-link[aria-current='page'] .nav-link__icon { background: #e6f1f8; color: #1e4e8c; }
    .app-sidebar--patient .nav-badge { background: #fff; color: #1e3a5f; }
    .app-sidebar--patient .btn--sidebar { background: transparent; border-color: rgba(255, 255, 255, .75); color: #fff; }
</style>
@php
    // [nom de route, libellé, icône, compteur]
    $items = [
        ['patient.dashboard', 'Tableau de bord', 'home'],
        ['patient.doctors.index', 'Médecins', 'user'],
        ['patient.appointments.create', 'Prendre rendez-vous', 'calendar-plus'],
        ['patient.appointments.index', 'Mes rendez-vous', 'list'],
        ['patient.record', 'Mon dossier', 'document'],
        ['notifications.index', 'Notifications', 'bell', $unreadCount],
        ['incidents.create', 'Signaler un problème', 'alert'],
    ];
@endphp
<nav class="sidebar-nav" aria-labelledby="sidebar-heading">
    <p class="sidebar-heading" id="sidebar-heading">Menu</p>
    <ul>
        @foreach ($items as $item)
            @php([$route, $libelle, $icone] = $item)
            <li>
                <a class="nav-link" href="{{ Route::has($route) ? route($route) : '#' }}" @if (request()->routeIs($route, $route.'.*')) aria-current="page" @endif>
                    <span class="nav-link__icon"><x-icon :name="$icone" /></span>
                    <span class="nav-link__label">{{ $libelle }}</span>
                    @if (! empty($item[3])) <span class="nav-badge">{{ $item[3] }}</span> @endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>
