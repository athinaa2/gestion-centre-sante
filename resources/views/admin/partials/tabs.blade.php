<nav class="btn-row" aria-label="Rubriques du catalogue">
    @foreach (['specialties' => 'Spécialités', 'services' => 'Services', 'rooms' => 'Salles', 'exam-types' => 'Examens', 'doctors' => 'Médecins', 'nurses' => 'Infirmiers'] as $page => $label)
        <a @class(['btn', 'btn--sm', 'btn--primary' => request()->routeIs("admin.$page.*"), 'btn--outline' => ! request()->routeIs("admin.$page.*")])
           href="{{ route("admin.$page.index") }}">{{ $label }}</a>
    @endforeach
</nav>
