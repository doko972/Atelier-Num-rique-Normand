{{--
    Jeu d'icônes intégré, sans police externe ni requête réseau.

    Les icônes sont purement décoratives : elles portent aria-hidden et sont
    toujours accompagnées d'un texte.
--}}
@props(['name' => 'aide'])

@php
    $paths = [
        'ordinateur' => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'telephone' => '<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/>',
        'internet' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18a15 15 0 0 1 0-18"/>',
        'courriel' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'administration' => '<path d="M3 10 12 4l9 6"/><path d="M5 10v9M19 10v9M9 10v9M15 10v9M3 20h18"/>',
        'famille' => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20a6 6 0 0 1 12 0M15 20a4.5 4.5 0 0 1 6 0"/>',
        'securite' => '<path d="M12 3 5 6v6c0 4 3 7.5 7 9 4-1.5 7-5 7-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'photo' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m4 18 5-4 4 3 3-2 4 3"/>',
        'agenda' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'horloge' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'lieu' => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'personnes' => '<circle cx="9" cy="8" r="3.2"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 5.5a3.2 3.2 0 0 1 0 6M17 20a6.4 6.4 0 0 0-2-4.6"/>',
        'coeur' => '<path d="M12 20s-7-4.5-7-9.5A4 4 0 0 1 12 8a4 4 0 0 1 7 2.5C19 15.5 12 20 12 20z"/>',
        'discussion' => '<path d="M20 15a2 2 0 0 1-2 2H8l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z"/>',
        'wifi' => '<path d="M2 9a15 15 0 0 1 20 0"/><path d="M5 12.5a10 10 0 0 1 14 0"/><path d="M8.5 16a5 5 0 0 1 7 0"/><path d="M12 19.5h.01"/>',
        'liaison' => '<path d="M2 21v-6l4-3 4 3v6z"/><path d="M14 21v-6l4-3 4 3v6z"/><path d="M6 8c3-4 9-4 12 0" stroke-dasharray="2 2"/>',
        'exterieur' => '<path d="M12 22v-5"/><path d="M12 3 5 13h14z"/><path d="M8 8.5 12 3l4 5.5"/>',
        'antenne' => '<path d="M4 10a8 8 0 0 0 10 10z"/><path d="m9 15 5-5"/><circle cx="15" cy="9" r="1.5"/><path d="M17 4a5 5 0 0 1 3 3"/>',
        'baie' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M4 8h16M4 13h16M7 5.5h.01M7 10.5h.01M7 15.5h.01"/>',
        'camera' => '<rect x="3" y="7" width="13" height="10" rx="2"/><path d="m16 11 5-3v8l-5-3"/>',
        'outils' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/>',
        'maison' => '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'prise' => '<path d="M9 2v5M15 2v5"/><path d="M6 7h12v4a6 6 0 0 1-12 0z"/><path d="M12 17v5"/>',
        'tracteur' => '<circle cx="7" cy="17" r="3"/><circle cx="18" cy="18" r="2"/><path d="M4 14V8h6l2 6"/><path d="M10 17h6"/><path d="M12 14h7v2.5"/><path d="M15 14V9"/><path d="M6 8V5h3"/>',
        'whatsapp' => '<path d="M12 3.5A8.5 8.5 0 0 0 4.7 16.3L3.5 20.5 7.8 19.3A8.5 8.5 0 1 0 12 3.5z"/><path d="M9.2 8.4c-.2 2.9 2.5 5.9 5.6 6.3l1.2-1.3-1.9-1-.9.9c-1.1-.5-2.2-1.6-2.7-2.7l.9-.9-1-1.9z"/>',
        'loupe' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'aide' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7"/><path d="M12 17h.01"/>',
        'document' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>',
        'telecharger' => '<path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M4 20h16"/>',
        'alerte' => '<path d="M12 4 2.5 20h19z"/><path d="M12 10v4M12 17h.01"/>',
        'intelligence' => '<rect x="7" y="7" width="10" height="10" rx="2"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
    ];

    $path = $paths[$name] ?? $paths['aide'];
@endphp

<svg
    {{ $attributes }}
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.6"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    focusable="false"
>{!! $path !!}</svg>
