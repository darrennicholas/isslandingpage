@props(['variant' => 'dark'])

@php
    $isLight = $variant === 'light';
@endphp

<a
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-3', 'href' => url('/'), 'aria-label' => 'ISS - Interskala Sehat Sejahtera']) }}
>
    <span class="relative grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-[14px] bg-gradient-to-br from-iss-400 via-iss-600 to-iss-900 shadow-[0_10px_24px_-12px_rgba(6,47,58,0.55)]">
        <span class="absolute -right-2 -top-2 h-5 w-5 rounded-full bg-white/15"></span>
        <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" />
            <circle cx="18.5" cy="5.5" r="1.8" fill="#8ce7ef" />
        </svg>
    </span>

    <span class="flex flex-col leading-none">
        <span class="text-[1.02rem] font-extrabold tracking-[-0.03em] {{ $isLight ? 'text-white' : 'text-iss-950' }}">
            interskala
        </span>
        <span class="mt-1.5 text-[0.58rem] font-semibold uppercase tracking-[0.26em] {{ $isLight ? 'text-iss-200' : 'text-iss-600' }}">
            sehat sejahtera
        </span>
    </span>
</a>
