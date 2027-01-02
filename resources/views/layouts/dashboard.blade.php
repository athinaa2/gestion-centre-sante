@php
    /*
     * Rôle de l'utilisateur connecté.
     * TEST : passé par la vue enfant, ex. @extends('layouts.dashboard', ['role' => 'patient']).
     * PRODUCTION : remplacer la ligne suivante par  $role = auth()->user()->role;
     * Le rôle est vérifié contre une liste blanche : il sert à choisir le menu à inclure.
     */
    $role = in_array($role ?? null, ['patient', 'technician', 'doctor', 'admin'], true) ? $role : 'patient';

    // Variante de navigation selon le rôle : topbar (patient), rail (technicien), sidebar (médecin, admin).
    $nav = ['patient' => 'sidebar', 'technician' => 'rail', 'doctor' => 'sidebar', 'admin' => 'sidebar'][$role];

    // Données factices du profil (PRODUCTION : remplacer par auth()->user()).
    // 'tone' ne sert que pour la variante sidebar : médecin = claire, admin = foncée.
    $profiles = [
        'patient' => ['name' => '[Nom Prénom]', 'subtitle' => 'Espace patient', 'pill' => '[Prénom]', 'icon' => 'user', 'search' => null, 'tone' => 'patient'],
        'technician' => ['name' => '[Nom Prénom]', 'subtitle' => 'Technicien(ne)', 'pill' => '[Prénom]', 'icon' => 'user', 'search' => 'Rechercher un patient…', 'tone' => null],
        'doctor' => ['name' => 'Dr. [Nom Prénom]', 'subtitle' => 'Médecin · [Spécialité]', 'pill' => 'Dr. [Nom]', 'icon' => 'user', 'search' => 'Rechercher…', 'tone' => 'light'],
        'admin' => ['name' => '[Nom Prénom]', 'subtitle' => 'Administrateur', 'pill' => 'Admin', 'icon' => 'shield-check', 'search' => 'Rechercher…', 'tone' => 'dark'],
    ];
    $profile = $profiles[$role];

    // Vrai nom de la personne connectée à la place des textes d'essai
    if ($u = auth()->user()) {
        $nom = $u->last_name.' '.$u->first_name;
        $profile['name'] = $role === 'doctor' ? 'Dr. '.$nom : $nom;
        $profile['pill'] = $role === 'doctor' ? 'Dr. '.$u->last_name : $u->first_name;
        if ($role === 'doctor') {
            $profile['subtitle'] = 'Médecin';
        }
    }
    if ($role === 'doctor' && auth()->check()) {
        $unreadCount = \Illuminate\Support\Facades\DB::table('notifications')->where('user_id', auth()->id())->whereNull('read_at')->count();
    }
    $unreadCount = $unreadCount ?? ($role === 'technician' ? 2 : 3);
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Espace') | Centre de Radiologie</title>
    <meta name="robots" content="noindex">
    <link rel="preload" href="{{ asset('fonts/Outfit-Variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Heading-Variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($role === 'doctor')
        @include('f4.style-medecin')
    @endif
</head>
<body class="app-body app-body--{{ $nav }}">
    <a class="skip-link" href="#main">Aller au contenu</a>

    @if ($nav === 'topbar')
        {{-- PATIENT : barre de navigation arrondie en haut, pas de barre latérale --}}
        @include('partials.topnav-patient')

        <div class="app-main app-main--wide">
            @include('partials.topbar')
            <main id="main" class="app-content">
                @include('partials.flash-messages')
                @yield('content')
            </main>
        </div>
    @else
        <div class="app-shell app-shell--{{ $nav }}">
            @if ($nav === 'rail')
                {{-- TECHNICIEN : colonne d'icônes (menu burger sous 1024 px) --}}
                @include('partials.rail-technician')
            @else
                {{-- MÉDECIN (claire) et ADMIN (foncée) : barre latérale complète --}}
                <aside class="app-sidebar app-sidebar--{{ $profile['tone'] }}" id="app-sidebar" aria-label="Espace {{ $profile['subtitle'] }}">
                    <a class="brand {{ $profile['tone'] === 'dark' ? 'brand--light' : '' }}" href="{{ route('home') }}" aria-label="Centre de Radiologie, retour à l’accueil">
                        <x-icon name="logo" class="brand__icon" />
                        <span class="brand__text">
                            <span class="brand__name">Centre de Radiologie</span>
                            <span class="brand__sub">Imagerie médicale · Tanger</span>
                        </span>
                    </a>

                    <div class="sidebar-user">
                        <span class="avatar avatar--sm"><x-icon :name="$profile['icon']" /></span>
                        <div>
                            <p class="sidebar-user__name">{{ $profile['name'] }}</p>
                            <p class="sidebar-user__role">{{ $profile['subtitle'] }}</p>
                        </div>
                    </div>

                    {{-- Carte contextuelle + menu du rôle ($role est validé plus haut) --}}
                    @include('partials.sidebar-'.$role)

                    <form class="sidebar-logout" method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                        @csrf
                        <button class="btn btn--sidebar btn--block" type="submit"><x-icon name="logout" /> Se déconnecter</button>
                    </form>
                </aside>
            @endif

            <div class="app-main">
                @include('partials.topbar')
                <main id="main" class="app-content">
                    @include('partials.flash-messages')
                    @yield('content')
                </main>
            </div>
        </div>
    @endif
</body>
</html>
