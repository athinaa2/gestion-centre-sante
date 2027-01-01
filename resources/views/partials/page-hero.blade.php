{{-- Variables : $title, $lead, $crumb (libellé de la page courante) --}}
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <ol>
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li aria-current="page">{{ $crumb }}</li>
            </ol>
        </nav>
        <h1>{{ $title }}</h1>
        <p class="lead">{{ $lead }}</p>
    </div>
</section>
