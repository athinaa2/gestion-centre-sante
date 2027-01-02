@php
    use Illuminate\Support\Facades\DB;

    // Chiffres réels du médecin connecté
    $medecinId = DB::table('doctors')->where('user_id', auth()->id())->value('id');
    $rdv = fn () => DB::table('appointments as a')->where('a.doctor_id', $medecinId);
    $duJour = $rdv()->whereDate('a.starts_at', today())->whereIn('a.status', ['confirmed', 'completed'])->count();
    $demandes = $rdv()->where('a.status', 'pending')->where('a.starts_at', '>=', now())->count();
    $suivant = $rdv()->whereDate('a.starts_at', today())->where('a.starts_at', '>=', now())->where('a.status', 'confirmed')->orderBy('a.starts_at')->value('a.starts_at');
    $aRediger = $rdv()->whereIn('a.status', ['confirmed', 'completed'])->where('a.starts_at', '<=', now())
        ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('reports as r')->whereColumn('r.appointment_id', 'a.id')->where('r.status', 'validated'))
        ->count();

    $context = [
        'label' => 'Aujourd’hui',
        'title' => $duJour.' examen'.($duJour > 1 ? 's' : '').' · '.$demandes.' demande'.($demandes > 1 ? 's' : ''),
        'text' => $suivant ? 'Prochain patient à '.\Carbon\Carbon::parse($suivant)->format('H:i') : 'Aucun autre patient aujourd’hui',
    ];

    // [route, libellé, icône, pages qui activent l'entrée, compteur]
    $items = [
        ['doctor.agenda', 'Agenda du jour', 'calendar-plus', ['doctor.agenda']],
        ['doctor.requests', 'Demandes', 'inbox', ['doctor.requests*'], $demandes],
        ['doctor.planning', 'Mon planning', 'clock', ['doctor.planning*']],
        ['doctor.patients', 'Patients et dossiers', 'user', ['doctor.patients*']],
        ['comptes-rendus.index', 'Comptes rendus', 'pencil', ['comptes-rendus.*', 'doctor.report'], $aRediger],
        ['ordonnances.index', 'Ordonnances', 'clipboard', ['ordonnances.*']],
        ['incidents.create', 'Signaler un incident', 'alert', ['incidents.*']],
    ];
@endphp

@include('partials.sidebar-context', ['context' => $context])

<nav class="sidebar-nav" aria-labelledby="sidebar-heading">
    <p class="sidebar-heading" id="sidebar-heading">Menu</p>
    <ul>
        @foreach ($items as $item)
            <li>
                <a class="nav-link" href="{{ Route::has($item[0]) ? route($item[0]) : '#' }}" @if (request()->routeIs(...$item[3])) aria-current="page" @endif>
                    <span class="nav-link__icon"><x-icon :name="$item[2]" /></span>
                    <span class="nav-link__label">{{ $item[1] }}</span>
                    @if (! empty($item[4]))
                        <span class="nav-badge">{{ $item[4] }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>
