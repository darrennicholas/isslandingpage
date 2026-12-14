@props(['name', 'class' => 'h-5 w-5'])

<svg
    {{ $attributes->merge([
        'class' => $class,
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '1.8',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden' => 'true',
    ]) }}
>
    @switch($name)
        @case('arrow-right')
            <path d="M4 12h15" />
            <path d="m13 6 6 6-6 6" />
            @break

        @case('arrow-up-right')
            <path d="M7 17 17 7" />
            <path d="M7 7h10v10" />
            @break

        @case('chevron-right')
            <path d="m9 5 7 7-7 7" />
            @break

        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break

        @case('home')
            <path d="M3 10.5 12 3l9 7.5" />
            <path d="M5 9.5V21h14V9.5" />
            <path d="M9.5 21v-6h5v6" />
            @break

        @case('building')
            <rect x="4" y="3" width="16" height="18" rx="1.5" />
            <path d="M8 7h2M14 7h2M8 11h2M14 11h2M8 15h2M14 15h2M10 21v-3h4v3" />
            @break

        @case('flag')
            <path d="M5 21V4" />
            <path d="M5 5h11l-2 4 2 4H5" />
            @break

        @case('newspaper')
            <path d="M4 5h12a2 2 0 0 1 2 2v12H6a2 2 0 0 1-2-2V5Z" />
            <path d="M4 7H3a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h1" />
            <path d="M8 9h6M8 13h6M8 17h4" />
            @break

        @case('logout')
            <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3" />
            <path d="m10 17 5-5-5-5" />
            <path d="M15 12H3" />
            @break

        @case('x')
            <path d="m6 6 12 12M18 6 6 18" />
            @break

        @case('phone')
            <path d="M8.5 3.5h-3A1.5 1.5 0 0 0 4 5.2c.4 7.4 6.4 13.4 13.8 13.8a1.5 1.5 0 0 0 1.7-1.5v-3a1.4 1.4 0 0 0-1.1-1.4l-2.6-.6a1.4 1.4 0 0 0-1.4.5l-.8 1a13.4 13.4 0 0 1-4.6-4.6l1-.8a1.4 1.4 0 0 0 .5-1.4l-.6-2.6a1.4 1.4 0 0 0-1.4-1.1Z" />
            @break

        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2.5" />
            <path d="m4 7 8 6 8-6" />
            @break

        @case('lock')
            <rect x="4" y="10" width="16" height="11" rx="2.5" />
            <path d="M8 10V7a4 4 0 1 1 8 0v3" />
            @break

        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break

        @case('pencil')
            <path d="m15 5 4 4M4 20l4.2-.9L19 8.3a2.1 2.1 0 0 0-3-3L5.2 16.1 4 20Z" />
            @break

        @case('trash')
            <path d="M4 7h16M10 11v6M14 11v6M5.5 7l1 13h11l1-13M9 7V4h6v3" />
            @break

        @case('image')
            <rect x="3" y="4" width="18" height="16" rx="2.5" />
            <circle cx="8.5" cy="9.5" r="1.5" fill="currentColor" stroke="none" />
            <path d="m4 17 5-5 4 4 3-3 4 4" />
            @break

        @case('monitor')
            <rect x="3" y="4" width="18" height="12" rx="2" />
            <path d="M8 20h8M12 16v4" />
            @break

        @case('smartphone')
            <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
            <path d="M11 18.5h2" />
            @break

        @case('map-pin')
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.6" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break

        @case('check')
            <path d="m5 12 4.5 4.5L19 7" />
            @break

        @case('flask')
            <path d="M9.5 3v6.2L4.8 18a1.8 1.8 0 0 0 1.5 2.7h11.4a1.8 1.8 0 0 0 1.5-2.7L14.5 9.2V3" />
            <path d="M8 3h8M7.4 14h9.2" />
            @break

        @case('heart-pulse')
            <path d="M20.8 8.6a4.9 4.9 0 0 0-8.8-2.8 4.9 4.9 0 0 0-8.8 2.8c0 5.4 8.8 10.6 8.8 10.6s8.8-5.2 8.8-10.6Z" />
            <path d="M3.8 11.4h3.1l1.4-2.8 2.4 5.2 1.7-3.2h7.8" />
            @break

        @case('hospital')
            <path d="M4 21V5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5V21" />
            <path d="M2.5 21h19M9 7h6M12 4v6M8 13h2M14 13h2M8 17h2M14 17h2M10 21v-3h4v3" />
            @break

        @case('shield-check')
            <path d="M12 3 4.5 6v5.4c0 4.8 3.2 8.2 7.5 9.6 4.3-1.4 7.5-4.8 7.5-9.6V6L12 3Z" />
            <path d="m8.6 11.8 2.3 2.3 4.5-4.5" />
            @break

        @case('truck')
            <path d="M3 6.5h10.5V17H3zM13.5 10H18l3 3v4h-7.5" />
            <circle cx="7" cy="18" r="2" />
            <circle cx="17" cy="18" r="2" />
            @break

        @case('users')
            <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20" />
            <circle cx="9.5" cy="7.5" r="3.5" />
            <path d="M17 11a3 3 0 0 0 0-6M21 20v-1.5a4 4 0 0 0-3-3.8" />
            @break

        @case('instagram')
            <rect x="3.5" y="3.5" width="17" height="17" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none" />
            @break

        @case('facebook')
            <path fill="currentColor" stroke="none" d="M14.6 8.4h2.5V5.5h-2.6c-2.3 0-3.7 1.4-3.7 3.8v2H8.2V14h2.6v6h3.2v-6h2.5l.5-2.7h-3v-1.6c0-.8.3-1.3 1.1-1.3Z" />
            @break

        @case('layers')
            <path d="m12 3 9 5-9 5-9-5 9-5Z" />
            <path d="m3 12 9 5 9-5M3 16l9 5 9-5" />
            @break

        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break

        @case('search')
            <circle cx="11" cy="11" r="6.5" />
            <path d="m16 16 4 4" />
            @break

        @case('sliders')
            <path d="M4 7h16M4 12h16M4 17h16" />
            <circle cx="9" cy="7" r="2" fill="currentColor" stroke="none" />
            <circle cx="15" cy="12" r="2" fill="currentColor" stroke="none" />
            <circle cx="8" cy="17" r="2" fill="currentColor" stroke="none" />
            @break

        @case('package')
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" />
            <path d="m4 7.5 8 4.5 8-4.5M12 12v9" />
            @break

        @case('tag')
            <path d="M20 13 13 20a2 2 0 0 1-2.8 0L4 13.8V4h9.8l6.2 6.2a2 2 0 0 1 0 2.8Z" />
            <circle cx="8.5" cy="8.5" r="1" />
            @break

        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5M12 8h.01" />
            @break

        @case('chat')
            <path d="M20 11.5a7.5 7.5 0 0 1-10.9 6.7L4 20l1.4-4.2A7.5 7.5 0 1 1 20 11.5Z" />
            <path d="M8.5 11h7M8.5 14h4" />
            @break

        @case('grid')
            <rect x="4" y="4" width="6" height="6" rx="1" />
            <rect x="14" y="4" width="6" height="6" rx="1" />
            <rect x="4" y="14" width="6" height="6" rx="1" />
            <rect x="14" y="14" width="6" height="6" rx="1" />
            @break

        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break

        @case('droplet')
            <path d="M12 3c3.4 4.1 6 6.9 6 10a6 6 0 0 1-12 0c0-3.1 2.6-5.9 6-10Z" />
            @break

        @case('handshake')
            <path d="m7 11 3-3 2 2 2-2 3 3" />
            <path d="M7 11 4.5 13.5a2 2 0 0 0 2.8 2.8L9 14.6" />
            <path d="m17 11 2.5 2.5a2 2 0 0 1-2.8 2.8L15 14.6" />
            <path d="m9 17 1.5 1.5a2 2 0 0 0 2.8 0L15 17" />
            @break

        @case('wrench')
            <path d="M14.7 6.3a4 4 0 0 0-5.3 5.3L3 18l3 3 6.4-6.4a4 4 0 0 0 5.3-5.3l-2.6 2.6-2.8-2.8 2.4-2.8Z" />
            @break

        @case('lightbulb')
            <path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.7.7 1 1.5 1 2.5h6c0-1 .3-1.8 1-2.5A6 6 0 0 0 12 3Z" />
            @break

        @case('globe')
            <circle cx="12" cy="12" r="9" />
            <path d="M3.5 9h17M3.5 15h17M12 3c2.4 2.5 3.6 5.5 3.6 9s-1.2 6.5-3.6 9c-2.4-2.5-3.6-5.5-3.6-9S9.6 5.5 12 3Z" />
            @break

        @case('whatsapp')
            <path d="M20.5 11.6a8.5 8.5 0 0 1-12.7 7.4L3.5 20l1.1-4.1A8.5 8.5 0 1 1 20.5 11.6Z" />
            <path d="M8.8 8.0c.2 2.8 2.4 5 5.2 5.2l.9-1.6 1.9.8v1.5c0 .6-.5 1-1 1A7.9 7.9 0 0 1 8 8.1c0-.6.4-1 1-1h1.5l.7 1.8L9.9 10" />
            @break

        @case('sparkles')
            <path d="m12 3 1.3 3.7L17 8l-3.7 1.3L12 13l-1.3-3.7L7 8l3.7-1.3L12 3Z" />
            <path d="m19 14 .8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8L19 14ZM5 14l.7 1.8L7.5 16l-1.8.8L5 18.5l-.7-1.7L2.5 16l1.8-.2L5 14Z" />
            @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
