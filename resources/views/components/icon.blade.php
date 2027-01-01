@props(['name'])
@php
    // Chemins SVG (viewBox 24x24, trait). Plusieurs tracés sont séparés par « | ».
    $icons = [
        'logo' => 'M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z|M12 9v6|M9 12h6',
        'shield' => 'M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z',
        'shield-check' => 'M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z|M9 12l2 2 4-4',
        'calendar' => 'M4 6h16v14H4z|M4 10h16|M8 3v4|M16 3v4',
        'document' => 'M7 3h7l4 4v14H7z|M14 3v4h4|M9 12h6|M9 16h6',
        'lock' => 'M6 11h12v9H6z|M8 11V8a4 4 0 0 1 8 0v3',
        'user' => 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8z|M4 20c0-4 3.6-6 8-6s8 2 8 6',
        'eye' => 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z|M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
        'eye-off' => 'M3 3l18 18|M10.6 6.1A10 10 0 0 1 12 6c6 0 10 6 10 6a17 17 0 0 1-3.2 3.9|M6.5 7.6C3.9 9.4 2 12 2 12s4 7 10 7a9.7 9.7 0 0 0 4-.9|M9.9 9.9a3 3 0 0 0 4.2 4.2',
        'arrow' => 'M5 12h14|M13 6l6 6-6 6',
        'menu' => 'M4 6h16|M4 12h16|M4 18h16',
        'close' => 'M6 6l12 12|M18 6L6 18',
        'phone' => 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z',
        'mail' => 'M3 6h18v12H3z|M3 7l9 7 9-7',
        'pin' => 'M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z|M12 7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
        'sliders' => 'M4 7h10|M18 7h2|M4 17h2|M10 17h10|M16 4v6|M8 14v6',
        // Un pictogramme différent par 
        // À AJOUTER 
        // --- Pages connectées (lot 0) ---
        'home' => 'M4 11l8-7 8 7|M6 10v10h12V10|M10 20v-5h4v5',
        'calendar-plus' => 'M4 6h16v14H4z|M4 10h16|M8 3v4|M16 3v4|M12 13v4|M10 15h4',
        'list' => 'M9 6h11|M9 12h11|M9 18h11|M4 6h.01|M4 12h.01|M4 18h.01',
        'bell' => 'M6 16v-5a6 6 0 1 1 12 0v5l1.5 2h-15z|M10 21h4',
        'alert' => 'M12 4l9 16H3z|M12 10v4|M12 17h.01',
        'logout' => 'M10 4H5v16h5|M15 8l4 4-4 4|M19 12H9',
        'search' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14z|M20 20l-4-4',
        'inbox' => 'M4 13l2-8h12l2 8|M4 13v6h16v-6|M4 13h5l1 2h4l1-2h5',
        'clock' => 'M12 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16z|M12 8v4l3 2',
        'pencil' => 'M4 20l1-4L16 5l3 3L8 19z|M14 7l3 3',
        'clipboard' => 'M8 4h8v3H8z|M6 5H5v16h14V5h-1|M9 13l2 2 4-4',
        'bars' => 'M5 20v-8|M12 20V5|M19 20V9',
        'user-plus' => 'M10 5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z|M3 20c0-3.5 3-5 7-5|M18 9v6|M15 12h6',
        'grid' => 'M4 4h6v6H4z|M14 4h6v6h-6z|M4 14h6v6H4z|M14 14h6v6h-6z',
        'pulse' => 'M3 12h4l2-6 4 12 2-6h6',
        'check' => 'M5 12l5 5 9-10',
        'info' => 'M12 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16z|M12 11v5|M12 8h.01',
        'mri' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z|M12 7.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9z|M2 12h2|M20 12h2',
        'scanner' => 'M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1z|M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z|M6 9h.01',
        'ultrasound' => 'M3 12c2-5 4-5 6 0s4 5 6 0 4-5 6 0|M5 19h14',
        'bone' => 'M8.5 15.5l7-7|M6 14a2.5 2.5 0 1 0 3.5 3.5A2.5 2.5 0 0 0 6 14z|M14.5 6.5a2.5 2.5 0 1 0 3.5 3.5 2.5 2.5 0 0 0-3.5-3.5z',
        'needle' => 'M4 20l6-6|M11 7l6 6-4 4-6-6z|M13 5l6 6|M16 4l4 4',
        'mammography' => 'M4 7h16|M4 17h16|M7 7c0 6 10 6 10 0|M12 11v2',
        'ribcage' => 'M12 3v18|M12 7c-4 0-7 1-8 4|M12 7c4 0 7 1 8 4|M12 12c-3 0-5 1-6 3|M12 12c3 0 5 1 6 3',
        'tooth' => 'M8 3C5.5 3 4 5 4 7.5c0 3 1.5 4 2 7 .5 3 1 6 2.5 6 1.5 0 1.5-4 3.5-4s2 4 3.5 4c1.5 0 2-3 2.5-6 .5-3 2-4 2-7C20 5 18.5 3 16 3c-1.5 0-2.5.8-4 .8S9.5 3 8 3z',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @foreach (explode('|', $icons[$name] ?? '') as $d)
        <path d="{{ $d }}" />
    @endforeach
</svg>
