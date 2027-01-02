{{-- Menu vertical bleu du patient, d'après la maquette. Variable héritée : $unreadCount --}}
<style>
    @font-face { font-family: 'Albert Sans'; font-weight: 400; font-display: swap; src: url('/fonts/albert-sans-400.woff2') format('woff2'); }
    @font-face { font-family: 'Albert Sans'; font-weight: 600; font-display: swap; src: url('/fonts/albert-sans-600.woff2') format('woff2'); }
    @font-face { font-family: 'Albert Sans'; font-weight: 700; font-display: swap; src: url('/fonts/albert-sans-700.woff2') format('woff2'); }
    @font-face { font-family: 'Newsreader'; font-weight: 600; font-display: swap; src: url('/fonts/newsreader-600.woff2') format('woff2'); }
    .app-main h1, .app-main h2, .app-main h3 { font-family: 'Newsreader', Georgia, serif; font-weight: 600; color: #1e3a5f; }
    :root { --font-body: 'Albert Sans', system-ui, sans-serif; --font: var(--font-body); }
    body { background: #eef5fb radial-gradient(60rem 22rem at 100% 0, #cbe0f5, transparent 70%) no-repeat; }
    .app-shell, .app-main { background: transparent; }
    .app-shell::before, .app-main::before, body::before { display: none; }
    .app-sidebar--patient {
        background:
            radial-gradient(circle 215px at 240px 60px, transparent 0 164px, rgba(255, 255, 255, .07) 165px 214px, transparent 215px),
            radial-gradient(circle 130px at 40px calc(100% - 40px), rgba(255, 255, 255, .07) 0 129px, transparent 130px),
            linear-gradient(165deg, #3a78bd, #1e4e8c);
        color: #fff; border: 0;
    }
    body, .app-shell, .app-main { background-image: none !important; }
    body { background: #eef5fb radial-gradient(60rem 22rem at 100% 0, #cbe0f5, transparent 70%) no-repeat !important; }
    .app-shell, .app-main { background-color: transparent !important; }
    .app-sidebar--patient .brand { gap: .55rem; }
    .app-sidebar--patient .brand__name { font-size: 1.02rem; font-weight: 700; white-space: nowrap; }
    .app-sidebar--patient .brand__sub { font-size: .65rem; letter-spacing: .04em; white-space: nowrap; }
    .sidebar-rdv { margin-top: 1.25rem; padding: .8rem 1rem; border-radius: 16px; background: rgba(255, 255, 255, .14); }
    .sidebar-rdv p { margin: 0; color: #fff; font-size: .85rem; }
    .sidebar-rdv p:first-child { font-size: .7rem; font-weight: 600; opacity: .85; }
    .sidebar-rdv strong { font-size: .95rem; }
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
        ['mes-comptes-rendus.index', 'Mon dossier', 'document'],
        ['notifications.index', 'Notifications', 'bell', $unreadCount],
        ['incidents.create', 'Signaler un problème', 'alert'],
    ];
@endphp
<nav class="sidebar-nav" aria-labelledby="sidebar-heading">
    <p class="sidebar-heading" id="sidebar-heading">Menu</p>
    <ul>
        @foreach ($items as $item)
            @php
                [$route, $libelle, $icone] = $item;
                $actif = request()->routeIs($route, $route.'.*')
                    || ($route === 'mes-comptes-rendus.index' && request()->routeIs('mes-comptes-rendus.*', 'mes-ordonnances', 'pieces-jointes.*', 'patient.record'));
            @endphp
            <li>
                <a class="nav-link" href="{{ Route::has($route) ? route($route) : '#' }}" @if ($actif) aria-current="page" @endif>
                    <span class="nav-link__icon"><x-icon :name="$icone" /></span>
                    <span class="nav-link__label">{{ $libelle }}</span>
                    @if (! empty($item[3])) <span class="nav-badge">{{ $item[3] }}</span> @endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>

@php
    // Carte « Prochain rendez-vous » sous le menu (pas sur le tableau de bord, qui l'affiche déjà)
    $suivant = request()->routeIs('patient.dashboard') ? null : \Illuminate\Support\Facades\DB::table('appointments as a')
        ->join('patients as p', 'p.id', '=', 'a.patient_id')
        ->join('exam_types as e', 'e.id', '=', 'a.exam_type_id')
        ->join('doctors as d', 'd.id', '=', 'a.doctor_id')
        ->join('users as u', 'u.id', '=', 'd.user_id')
        ->where('p.user_id', auth()->id())
        ->where('a.starts_at', '>=', now())
        ->whereIn('a.status', ['pending', 'confirmed'])
        ->orderBy('a.starts_at')
        ->select('a.starts_at', 'e.name as examen', 'u.last_name', 'u.first_name')
        ->first();
@endphp
@if ($suivant)
    <div class="sidebar-rdv">
        <p>Prochain rendez-vous</p>
        <p><strong>{{ $suivant->examen }} · Dr. {{ $suivant->last_name }} {{ $suivant->first_name }}</strong></p>
        <p>{{ \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::parse($suivant->starts_at)->locale('fr')->isoFormat('ddd D MMM YYYY · HH:mm')) }}</p>
    </div>
@endif
