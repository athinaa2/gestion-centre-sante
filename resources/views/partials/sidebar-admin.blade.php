@php
    // Chiffres globaux du centre, sans aucune donnée médicale.
    $actifs = \App\Models\User::where('is_active', true)->count();
    $attente = \App\Models\AccountRequest::where('status', 'pending')->count();

    $context = ['label' => 'Mon centre', 'title' => $actifs.' comptes actifs', 'text' => $attente.' demandes en attente'];
    $items = [
        ['admin.statistics', 'Statistiques', 'bars'],
        ['admin.users', 'Utilisateurs', 'user'],
        ['admin.roles', 'Rôles et permissions', 'shield-check'],
        ['admin.account-requests', 'Demandes', 'user-plus', $attente, 'en attente'],
        ['admin.catalogue', 'Catalogue', 'grid'],
        ['admin.closures', 'Fermetures', 'clock'],
        ['admin.audit-log', 'Journal d’audit', 'document'],
    ];
@endphp
@include('partials.sidebar-nav', ['heading' => 'Administration', 'items' => $items, 'context' => $context])
