@php
    // Données factices (PRODUCTION : chiffres globaux du centre, sans aucune donnée médicale).
    $context = ['label' => 'Mon centre', 'title' => '42 comptes actifs', 'text' => '3 demandes en attente'];
    $items = [
        ['admin.statistics', 'Statistiques', 'bars'],
        ['admin.users', 'Utilisateurs', 'user'],
        ['admin.roles', 'Rôles et permissions', 'shield-check'],
        ['admin.account-requests', 'Demandes', 'user-plus', 3, 'en attente'],
        ['admin.catalogue', 'Catalogue', 'grid'],
        ['admin.closures', 'Fermetures', 'clock'],
        ['admin.audit-log', 'Journal d’audit', 'document'],
    ];
@endphp
@include('partials.sidebar-nav', ['heading' => 'Administration', 'items' => $items, 'context' => $context])
