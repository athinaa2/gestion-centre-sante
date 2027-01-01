<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Accueil') | Centre de Radiologie, Tanger</title>
    <meta name="description" content="@yield('description', 'Centre d’imagerie médicale à Tanger : IRM, scanner, échographie et plus. Rendez-vous en ligne et comptes rendus sécurisés.')">
    <link rel="preload" href="{{ asset('fonts/Outfit-Variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Heading-Variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">Aller au contenu</a>

    @include('partials.header')

    <main id="main">
        @yield('hero')
        @include('partials.flash-messages')
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
