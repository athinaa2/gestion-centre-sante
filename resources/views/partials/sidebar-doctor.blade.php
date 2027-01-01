@php
    // Données factices (PRODUCTION : agenda du médecin connecté).
    $context = ['label' => 'Aujourd’hui', 'title' => '7 examens · 4 demandes', 'text' => 'Prochain patient à 10:30'];
    $items = [
        ['doctor.agenda', 'Agenda du jour', 'calendar-plus'],
        ['doctor.requests', 'Demandes', 'inbox', 4, 'en attente'],
        ['doctor.planning', 'Mon planning', 'clock'],
        ['doctor.patients', 'Patients et dossiers', 'user'],
        ['doctor.report', 'Comptes rendus', 'pencil', 2, 'à rédiger'],
        ['doctor.prescriptions', 'Ordonnances', 'clipboard'],
        ['incidents.create', 'Signaler un incident', 'alert'],
    ];
@endphp
@include('partials.sidebar-nav', ['heading' => 'Menu', 'items' => $items, 'context' => $context])
