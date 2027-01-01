{{--
    Pages d'authentification et d'erreur : fond bleu foncé plein écran,
    à gauche logo + badge + grand titre + texte + 3 avantages, à droite UNE carte blanche.

    Sections de la vue enfant :
      title, panel_badge, panel_title, panel_text           (colonne de gauche)
      content                                               (dans la carte)
      badge        (facultatif) texte du badge de la carte, défaut « Espace sécurisé »
      hide_badge   (facultatif) @section('hide_badge', '1') : pas de badge dans la carte
      state_icon   (facultatif) nom d'icône : affiche un rond d'icône en haut de la carte (ex. 'mail')
      state_tone   (facultatif) info (défaut) | success | danger : couleur du rond d'icône
      footnote     (facultatif) petite phrase sous le formulaire
--}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Centre de Radiologie, Tanger</title>
    <meta name="robots" content="noindex">
    <link rel="preload" href="{{ asset('fonts/Outfit-Variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Heading-Variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <a class="skip-link" href="#main">Aller au contenu</a>

    <div class="auth-page">
        <div class="auth-intro">
            <a class="brand brand--light" href="{{ route('home') }}" aria-label="Centre de Radiologie, retour à l’accueil">
                <x-icon name="logo" class="brand__icon" />
                <span class="brand__text">
                    <span class="brand__name">Centre de Radiologie</span>
                    <span class="brand__sub">Imagerie médicale · Tanger</span>
                </span>
            </a>

            <div class="auth-intro__body">
                <p class="eyebrow">@yield('panel_badge')</p>
                <p class="auth-intro__title">@yield('panel_title')</p>
                <p class="auth-intro__text">@yield('panel_text')</p>
            </div>

            <ul class="benefits">
                <li><span class="benefits__icon"><x-icon name="calendar" /></span>Rendez-vous en ligne, 24 h/24</li>
                <li><span class="benefits__icon"><x-icon name="document" /></span>Comptes rendus disponibles en PDF</li>
                <li><span class="benefits__icon"><x-icon name="lock" /></span>Données médicales confidentielles</li>
            </ul>
        </div>

        <main id="main" class="auth-card">
            @include('partials.flash-messages')

            @hasSection('state_icon')
                <span class="state-icon state-icon--{{ trim($__env->yieldContent('state_tone', 'info')) }}">
                    <x-icon :name="trim($__env->yieldContent('state_icon'))" />
                </span>
            @elseif (! $__env->hasSection('hide_badge'))
                <p class="secure-badge"><x-icon name="shield" /> @yield('badge', 'Espace sécurisé')</p>
            @endif

            @yield('content')

            @hasSection('footnote')
                <p class="auth-footnote">@yield('footnote')</p>
            @endif
        </main>
    </div>
</body>
</html>
