@props(['name', 'class' => 'w-5 h-5'])
@php
    $paths = [
        'home' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5.5 9.5V20.5h13V9.5"/>',
        'chart' => '<path d="M7 20v-6"/><path d="M12 20V8"/><path d="M17 20v-9"/><path d="M4 20h16"/>',
        'package' => '<path d="M12 3l9 4.5v9L12 21l-9-4.5v-9L12 3Z"/><path d="M3 7.5 12 12l9-4.5"/><path d="M12 12v9"/>',
        'receipt' => '<path d="M5 3h14v16.6l-.5.4-2.7-1.8-2.7 1.8-2.7-1.8-2.7 1.8-2.7-1.8L5 19.6V3Z"/><path d="M9 8h6"/><path d="M9 12h6"/>',
        'tag' => '<path d="M3 3h10l8 8-10 10-8-8V3Z"/><path d="M7.5 7.5h.01"/>',
        'truck' => '<path d="M1 6h13v11H1z"/><path d="M14 9h5l3 3.5V17h-3"/><circle cx="6.5" cy="19.5" r="2"/><circle cx="17.5" cy="19.5" r="2"/>',
        'sliders' => '<path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/><path d="M9 7h.01"/><path d="M15 12h.01"/><path d="M7 17h.01"/>',
        'search' => '<circle cx="10" cy="10" r="7"/><path d="m15.5 15.5 5.5 5.5"/>',
        'calendar' => '<rect x="3" y="6" width="18" height="14" rx="1"/><path d="M3 10h18"/><path d="M8 3v4"/><path d="M16 3v4"/>',
        'download' => '<path d="M12 4v11"/><path d="m7 11 5 5 5-5"/><path d="M4 20h16"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'alert' => '<path d="M12 3 22 20H2L12 3Z"/><path d="M12 9.5V14"/><path d="M12 17h.01"/>',
        'ban' => '<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6 18.4 18.4"/>',
        'power' => '<path d="M12 3v8"/><path d="M18.36 6.64a9 9 0 1 1-12.73 0"/>',
        'x' => '<path d="m6 6 12 12"/><path d="M18 6 6 18"/>',
        'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
        'arrow-right' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'pencil' => '<path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>',
        'trash' => '<path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m19 6-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/>',
        'plus' => '<path d="M12 5v14"/><path d="M5 12h14"/>',
        'minus' => '<path d="M5 12h14"/>',
        'check' => '<path d="m5 13 4 4L19 7"/>',
        'doc' => '<path d="M6 3h9l4 4v14H6V3Z"/><path d="M9 8.5h6"/><path d="M9 12.5h6"/>',
        'settings' => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2Z"/><circle cx="12" cy="12" r="3"/>',
        'lock' => '<rect x="4" y="11" width="16" height="9" rx="1.5"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'printer' => '<path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
    ];
@endphp
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    {!! $paths[$name] !!}
</svg>
