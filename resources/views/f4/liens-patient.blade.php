<nav class="btn-row" aria-label="Mes documents">
    @foreach (['mes-comptes-rendus.index' => 'Comptes rendus', 'mes-ordonnances' => 'Ordonnances', 'pieces-jointes.index' => 'Joindre une ordonnance'] as $route => $libelle)
        <a class="btn btn--sm {{ request()->routeIs($route) ? 'btn--primary' : 'btn--outline' }}" href="{{ route($route) }}">{{ $libelle }}</a>
    @endforeach
</nav>
